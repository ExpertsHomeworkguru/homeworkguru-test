<?php

class SeoUtility
{

    /**
     * Convert text into SEO friendly slug
     */
    public static function slug($text)
    {
        $text = trim($text);

        // Special words (highest priority)
        $special = array(

            'C++'           => 'c-plus-plus',
            'C#'            => 'c-sharp',
            'F#'            => 'f-sharp',

            'ASP.NET'       => 'asp-dot-net',
            '.NET'          => 'dot-net',

            'Node.js'       => 'node-js',

            'AI/ML'         => 'ai-ml',
            'AI & ML'       => 'ai-and-ml',

            'UI/UX'         => 'ui-ux',

            'QA/QC'         => 'qa-qc'

        );

        foreach($special as $find => $replace){

            $text = str_ireplace($find,$replace,$text);

        }

        // Generic replacements
        $text = str_replace("&"," and ",$text);
        $text = str_replace("+"," plus ",$text);
        $text = str_replace("#"," sharp ",$text);
        $text = str_replace("/"," ",$text);
        $text = str_replace("."," ",$text);

        $text = strtolower($text);

        $text = preg_replace('/[^a-z0-9]+/','-',$text);

        $text = trim($text,'-');

        $text = preg_replace('/-+/','-',$text);

        return $text;
    }

public static function buildMap($list, $tableAlias, $field)
{
    $map = array();

    foreach($list as $row){

        if(empty($row[$tableAlias][$field])){
            continue;
        }

        $value = trim($row[$tableAlias][$field]);

        if($value==""){
            continue;
        }

        $map[self::slug($value)] = $value;

    }

    return $map;
}

    }