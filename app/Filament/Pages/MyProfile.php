<?php

namespace App\Filament\Pages;

use Filament\Auth\Pages\EditProfile;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;
use Override;

class MyProfile extends EditProfile
{
	protected string $view = 'filament.pages.my-profile';

	#[Override]
	public function getTitle(): string|Htmlable
	{
		return '';
	}

	// #[Override]
	// public function form(Schema $schema):Schema
	// {
	// 	return $schema
	// 		->components([
	// 			$this->getNameFormComponent(),
	// 			$this->getEmailFormComponent(),
	// 			$this->getPasswordFormComponent(),
	// 			$this->getPasswordConfirmationFormComponent(),
	// 			$this->getCurrentPasswordFormComponent(),
	// 			$this->getSaveFormAction(),
	// 			$this->getMultiFactorAuthenticationContentComponent(),
	// 		]);
	// }
}
