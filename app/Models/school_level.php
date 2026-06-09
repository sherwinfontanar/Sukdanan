<?php
 
namespace App\Models;
 
enum school_level: string
{
    case JhsBoy  = 'jhs_boy';
    case JhsGirl = 'jhs_girl';
    case ShsBoy  = 'shs_boy';
    case ShsGirl = 'shs_girl';
 
    public function label(): string
    {
        return match ($this) {
            self::JhsBoy  => 'Junior High School — Boy',
            self::JhsGirl => 'Junior High School — Girl',
            self::ShsBoy  => 'Senior High School — Boy',
            self::ShsGirl => 'Senior High School — Girl',
        };
    }
}