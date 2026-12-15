<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('about-project',function(){$this->comment('Geek Bazaar Admin — variant 1');})->purpose('Show project information');
