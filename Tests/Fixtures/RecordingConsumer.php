<?php

/**
 * Consumer used by the command-line test.
 *
 * @package   ConsumerProvider
 * @author    James John McGuire <jamesjohnmcguire@gmail.com>
 * @copyright 2026 James John McGuire <jamesjohnmcguire@gmail.com>
 * @license   MIT https://opensource.org/licenses/MIT
 * @link      https://github.com/jamesjohnmcguire/ConsumerProvider
 */

declare(strict_types=1);

namespace DigitalZenWorks\ConsumerProvider\Tests\Fixtures;

use digitalzenworks\ConsumerProvider\ConsumerInterface;

/**
 * Reports the first article title received from the provider.
 */
final class RecordingConsumer implements ConsumerInterface
{
	/**
	 * Prints the first title for the CLI test to assert.
	 *
	 * @param array<int, array<int, int|string>>|null $data The provider records.
	 *
	 * @return void
	 */
	public function process(?array $data): void
	{
		echo ($data[0][1] ?? '') . PHP_EOL;
	}
}
