<?php

namespace App\Helpers;

use App\Models\ExtraSetting;
use App\Models\Page;
use Illuminate\Support\Str;


function generateSKU($item)
{
    $brand = optional($item->brand)->name ?? 'XX'; // Fallback
    $category = optional($item->category)->name ?? 'CAT';

    $brandCode = strtoupper(Str::slug(Str::limit($brand, 3, ''), ''));
    $categoryCode = strtoupper(Str::slug(Str::limit($category, 4, ''), ''));
    $idPart = str_pad($item->id, 6, '0', STR_PAD_LEFT);

    return "{$brandCode}-{$categoryCode}-{$idPart}";
}

class Helper
{

 
    public static function renderStarRating($rating, $maxRating = 5)
    {
        $fullStar = "<i class = 'fas fa-star filled'></i>";
        $halfStar = "<i class = 'fas fa-star-half-alt filled'></i>";
        $emptyStar = "<i class = 'fas fa-star'></i>";
        $rating = $rating <= $maxRating ? $rating : $maxRating;

        $fullStarCount = (int) $rating;
        $halfStarCount = ceil($rating) - $fullStarCount;
        $emptyStarCount = $maxRating - $fullStarCount - $halfStarCount;

        $html = str_repeat($fullStar, $fullStarCount);
        $html .= str_repeat($halfStar, $halfStarCount);
        $html .= str_repeat($emptyStar, $emptyStarCount);

        return $html;
    }

    /**
     * Get value from extra_settings table by column name
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function extraSetting(string $key, $default = null)
    {
        static $setting = null;

        if (is_null($setting)) {
            $setting = ExtraSetting::first(); // assuming single row
        }

        return $setting->$key ?? $default;
    }
    
    public static function getHref($link){
          
     
        $href = "#";

        if ($link["type"] == 'home') {
            $href = route('front.index');
        } 
        else if ($link["type"] == 'shop') {
            $href = route('front.catalog');
        } 
        else if ($link["type"] == 'campaign') {
            $href = route('front.campaign');
        } 
        else if ($link["type"] == 'brand') {
            $href = route('front.brand');
        } 
        else if ($link["type"] == 'blog') {
            $href = route('front.blog');
        }
        else if ($link["type"] == 'faq') {
            $href = route('front.faq');
        } 
        else if ($link["type"] == 'contact') {
            $href = route('front.contact');
        } 
        else {
            $pageid = (int)$link["type"];
            $page = Page::find($pageid);
            if (!empty($page)) {
                $href = route('front.page', [$page->slug]);
            } else {
                $href = '#';
            }
        }

        return $href;
        
    }

    public static function createMenu($arr){
        echo '<ul style="z-index: 0;" class="submenu">';
        foreach ($arr["children"] as $el) {

            // determine the href
            $href = Helper::getHref($el);

            echo '<li>';
            echo '<a  href="'.$href.'" target="'.$el["target"].'">'.$el["text"].'</a>';
            if (array_key_exists("children", $el)) {
                Helper::createMenu($el);
            }
            echo '</li>';
        }
        echo '</ul>';
    }

    

}


