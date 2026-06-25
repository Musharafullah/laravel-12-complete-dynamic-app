<?php

namespace App\Interfaces;

use App\Dto\SiteSettings\ActiveLanguageDto;
use App\Dto\SiteSettings\BasicInfoDto;
use App\Dto\SiteSettings\InstallLanguageDto;
use App\Dto\SiteSettings\RegisterDto;
use App\Dto\SiteSettings\SmtpDto;
use App\Dto\SiteSettings\SocialDto;
use App\Dto\SiteSettings\UpdateDefaultLanguageDto;

interface SettingInterface
{
    public function index($relation = null);
    public function basic_info(BasicInfoDto $data);
    public function smtp_update(SmtpDto $data);
    public function social_update(SocialDto $data);
    public function register_update(RegisterDto $data);
    public function update_default_language(UpdateDefaultLanguageDto $data);
    public function install_language(InstallLanguageDto $data);
    public function active_language(ActiveLanguageDto $data);
    public function clear_cache();
}
