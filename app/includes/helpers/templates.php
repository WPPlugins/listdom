<?php
// no direct access
defined('ABSPATH') or die();

function lsd_template($tpl)
{
    $lsd = new LSD_Main();
    $path = $lsd->get_listdom_path().'/templates/'.ltrim($tpl, '/');

    return $path;
}