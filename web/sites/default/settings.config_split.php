<?php

/**
 * @file
 * Chooses the config split group for this environment.
 *
 * Included by settings.drupal_env.php when this file exists. Groups and the
 * default group are defined in denvConfigSplits.php. Locally, the group can be
 * switched with ./robo.sh denv:config-split-group.
 */

$split_group = NULL;

if (FALSE !== getenv('PLATFORM_BRANCH')) {
  $split_group = getenv('PLATFORM_BRANCH') === 'main' ? 'production' : NULL;
}
elseif (FALSE !== getenv('DRUPAL_ENV_LOCAL')) {
  // Show errors from here on. settings.local.php sets this too, but is
  // included too late to show errors thrown in settings.php.
  $config['system.logging']['error_level'] = 'verbose';
  $split_group = \DrupalEnv\ConfigSplit\ConfigSplitGroups::current();
  // This will be set later to the appropriate value by other settings files.
  unset($config['system.logging']['error_level']);
}

\DrupalEnv\ConfigSplit\ConfigSplitGroups::enable($config, $split_group);
