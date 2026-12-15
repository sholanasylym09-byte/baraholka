<?php
namespace App\Enums;
enum AdvertStatus:string { case Draft='draft'; case Pending='pending'; case Published='published'; case Rejected='rejected'; case Archived='archived'; public function label():string{return match($this){self::Draft=>'Черновик',self::Pending=>'На модерации',self::Published=>'Опубликовано',self::Rejected=>'Отклонено',self::Archived=>'В архиве'};} }
