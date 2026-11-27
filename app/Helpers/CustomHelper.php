<?php

if (!function_exists('normaliza')) {
    function normaliza($string)
    {
        $originales = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿŔŕ';
        $modificadas = 'aaaaaaaceeeeiiiidnoooooouuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr';
        $cadena = utf8_decode($string);
        $cadena = strtr($cadena, utf8_decode($originales), $modificadas);
        $cadena = strtolower($cadena);
        return utf8_encode($cadena);
    }
}

if (!function_exists('makeSlug')) {
    function makeSlug($string)
    {
        return strtolower(
            trim(
                preg_replace('/[^A-Za-z0-9-]+/', '_', normaliza($string))
            )
        );
    }
}

