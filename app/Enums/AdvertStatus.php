<?php
namespace App\\Enums;
enum AdvertStatus: string { case Draft='draft'; case Pending='pending'; case Published='published'; case Declined='declined'; case Archived='archived'; }