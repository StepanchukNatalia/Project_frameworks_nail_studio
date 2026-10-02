<?php
return ['name'=>env('APP_NAME','Nail Studio'),'env'=>env('APP_ENV','production'),'debug'=>(bool)env('APP_DEBUG',false),'url'=>env('APP_URL','http://localhost'),'timezone'=>'Europe/Prague','locale'=>'uk','fallback_locale'=>'en','cipher'=>'AES-256-CBC','key'=>env('APP_KEY')];
