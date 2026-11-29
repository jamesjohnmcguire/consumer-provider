<?php

/**
 * ConsumerInterface.php
 *
 * Version:     1.3.0
 * Author:      James John McGuire
 * Author URI:  http://www.digitalzenworks.com/
 * Minimum PHP version: 7.4
 *
 * @category  PHP
 * @package   ConsumerProvider
 * @author    James John McGuire <jamesjohnmcguire@gmail.com>
 * @copyright 2021 - 2026 James John McGuire <jamesjohnmcguire@gmail.com>
 * @license   MIT https://opensource.org/licenses/MIT
 * @link      https://github.com/jamesjohnmcguire/consumer-provider
 */

declare(strict_types=1);

namespace digitalzenworks\ConsumerProvider;

/**
 * ConsumerInterface
 *
 * @package ConsumerProvider
 */
interface ConsumerInterface
{
	/**
	 * Function process
	 *
	 * @param array<array-key, mixed>|null $data The input records.
	 *
	 * @return void
	 */
	public function process(?array $data): void;
}
