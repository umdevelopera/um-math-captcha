=== Ultimate Member - Math Captcha ===

Author: umdevelopera
Author URI: https://github.com/umdevelopera
Plugin URI: https://github.com/umdevelopera/um-math-captcha
Tags: ultimate member, math captcha, registration
License: GNU Version 3 or Any Later Version
License URI: http://www.gnu.org/licenses/gpl-3.0.txt

Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2,0

Requires UM core at least: 2.6.8
Tested with UM core up to: 2.14.3

== Description ==

Math Captcha allows you to use simple math problems for users to prove their human identity and protect your site from bots.

= Key Features =

* Adds the "Math Captcha" field to the registration form.
* Optionally adds the "Math Captcha" field to the login and profile forms.

= Documentation & Support =

This is a free extension created for the community.
The Ultimate Member team does not provide any support for this extension.
Open new issue in the GitHub repository if you face a problem:
https://github.com/umdevelopera/um-math-captcha/issues

Documentation is the README section in the GitHub repository:
https://github.com/umdevelopera/um-math-captcha

== Installation ==

You can install this plugin from the ZIP file as any other plugin. Follow this instruction:
https://wordpress.org/support/article/managing-plugins/#upload-via-wordpress-admin

Download ZIP file from GitHub or Google Drive. You can find download links here:
https://github.com/umdevelopera/um-math-captcha/releases

== Changelog ==

= 1.2.0: Desember 12, 2026 =

* A predefined "Math Captcha" field has been added to the "Fields Manager" window.
  This allows the "Math Captcha" field to be placed into any form, including login and profile forms.
* A "Math Captcha" metabox has been added to the registration form settings,
  allowing users to modify the Label, Placeholder, and Help Text for the captcha field.
* Information regarding the "Math Captcha" settings for the registration form has been added to the "Site Health - Info" section.
* Project information has been structured and included in the `composer.json` file,
  with a specified dependency on the `nettraction/Math_Captcha` library.

= 1.1.2: December 25, 2025 =

* Fixed: Dependenccy from UM core. Added Requires Plugins header.

= 1.1.1: November 17, 2024 =

* Fixed: "Load textdomain just in time" issue.

= 1.1.0: October 29, 2023 =

* Added: POT template file for translations.
* Added: language files for a German translation.
* Fixed: compatibility with the UM core version 2.0.7