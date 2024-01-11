<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_Plugin_Licensing')):

/**
 * Listdom Plugin Licensing Class.
 *
 * @class LSD_Plugin_Licensing
 * @version	1.0.0
 */
class LSD_Plugin_Licensing
{
    /**
     * @var string
     */
    private $license_key_option;

    /**
     * @var string
     */
    private $activation_id_option;

    /**
     * @var string
     */
    private $basename;

    /**
     * Constructor
     */
    function __construct(array $args = [])
    {
        $this->license_key_option = $args['license_key_option'] ?? $args['prefix'].'_purchase_code';
        $this->activation_id_option = $args['activation_id_option'] ?? $args['prefix'].'_activation_id';
        $this->basename = $args['basename'] ?? LSD_BASENAME;
    }

    public function getLicenseKey()
    {
        return get_option($this->license_key_option);
    }

    public function getActivationId()
    {
        return get_option($this->activation_id_option);
    }

    public function getBasename()
    {
        return $this->basename;
    }

    /**
     * Check to See if License is Valid
     *
     * @return bool
     */
    public function isLicenseValid(): bool
    {
        // License Key
        $license_key = $this->getLicenseKey();
        if(!trim($license_key)) return false;

        // Activation ID
        $activation_id = $this->getActivationId();
        if(!trim($activation_id)) return false;

        $request = wp_remote_get(LSD_LICENSING_SERVER, ['body' => ['action' => 'validate', 'basename' => $this->basename, 'code' => $license_key, 'url' => get_site_url(), 'activation_id' => $activation_id]]);
        if(!is_wp_error($request) && wp_remote_retrieve_response_code($request) === 200)
        {
            $JSON = wp_remote_retrieve_body($request);
            $response = json_decode($JSON, true);

            return (boolean) $response['status'] ?? 0;
        }

        return false;
    }

    public function activate(string $license_key): array
    {
        $request = wp_remote_get(LSD_LICENSING_SERVER, ['timeout'=> 10, 'body' => ['action' => 'activate', 'basename' => $this->basename, 'code' => $license_key, 'url' => get_site_url()]]);
        if(!is_wp_error($request) && wp_remote_retrieve_response_code($request) === 200)
        {
            $JSON = wp_remote_retrieve_body($request);
            $response = json_decode($JSON, true);

            $status = $response['status'] ?? 0;
            $message = $status
                ? esc_html__('License key is valid and your website activated successfully!', 'listdom')
                : esc_html__('License key is invalid or not for this product or its activation limit reached!', 'listdom');
            $activation_id = $response['activation_id'] ?? null;

            // NO JSON Response
            if(!is_array($response)) $message = esc_html__('It seems your website cannot webilia.com server for validating the license key! Please consult with your host provider.', 'listdom');

            if($status)
            {
                // Save License Key
                update_option($this->license_key_option, $license_key);

                // Save Activation ID for Validation
                update_option($this->activation_id_option, $activation_id);
            }
        }
        else
        {
            $status = 0;
            $message = is_wp_error($request) ? $request->get_error_message() : esc_html__('Something went wrong!', 'listdom');
        }

        return [$status, $message];
    }
}

endif;