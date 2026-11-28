<?php

/**
 * Unit Tests.
 *
 * @package   ConsumerProvider
 * @author    James John McGuire <jamesjohnmcguire@gmail.com>
 * @copyright 2021 - 2026 James John McGuire <jamesjohnmcguire@gmail.com>
 * @license   MIT https://opensource.org/licenses/MIT
 * @version   1.8.38
 * @link      https://github.com/jamesjohnmcguire/ConsumerProvider
 */

declare(strict_types=1);

namespace DigitalZenWorks\ConsumerProvider\Tests;

use digitalzenworks\ConsumerProvider\Processor;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

/**
 * Tests the command-line data handoff.
 */
final class UnitTests extends \PHPUnit\Framework\TestCase
{
	/**
	 * Passes a provider's records to the consumer through the CLI.
	 *
	 * @return void
	 */
	#[Group('basic')]
	#[Test]
	public function cliPassesProviderDataToConsumer(): void
	{
		$root = dirname(__DIR__);
		$client = sys_get_temp_dir() . '/consumer-provider-' .
			bin2hex(random_bytes(8));
		$package = $client . '/vendor/digitalzenworks/consumer-provider';
		$source = $package . '/SourceCode';
		$files =
		[
			'dzwcp-process',
			'SourceCode/Processor.php',
			'SourceCode/ProviderInterface.php',
			'SourceCode/ConsumerInterface.php'
		];
		$consumer = $client . '/RecordingConsumer.php';
		$errors = $client . '/stderr.log';

		mkdir($source, 0777, true);
		try
		{
			foreach ($files as $file)
			{
				copy($root . '/' . $file, $package . '/' . $file);
			}

			copy($root . '/Example/OldDatabase.php', $client . '/OldDatabase.php');
			copy(__DIR__ . '/Fixtures/RecordingConsumer.php', $consumer);

			$process = proc_open(
				[
					PHP_BINARY,
					'-n',
					'-d',
					'auto_prepend_file=' . $source . '/ConsumerInterface.php',
					$package . '/dzwcp-process',
					'OldDatabase',
					Fixtures\RecordingConsumer::class
				],
				[
					1 => ['pipe', 'w'],
					2 => ['file', $errors, 'w']
				],
				$pipes,
				$client);
			self::assertIsResource($process);
			$output = stream_get_contents($pipes[1]);
			fclose($pipes[1]);

			$exitCode = proc_close($process);
			$errorOutput = file_get_contents($errors);
			self::assertIsString($output);
			self::assertSame(0, $exitCode, $output . $errorOutput);
			self::assertSame('', $errorOutput);
			self::assertSame(
				"Processing...\nFirst Post",
				str_replace("\r\n", "\n", rtrim($output, "\r\n")));
		}
		finally
		{
			$paths = [$consumer, $client . '/OldDatabase.php', $errors];
			foreach ($files as $file)
			{
				$paths[] = $package . '/' . $file;
			}
			foreach ($paths as $path)
			{
				if (is_file($path) === true)
				{
					unlink($path);
				}
			}
			$directories =
			[
				$source,
				$package,
				dirname($package),
				$client . '/vendor',
				$client
			];
			foreach ($directories as $directory)
			{
				rmdir($directory);
			}
		}
	}

	/**
	 * Finds adapters without loading files or changing the working directory.
	 *
	 * @return void
	 */
	#[Group('basic')]
	#[Test]
	public function helpListsDeclaredAdapters(): void
	{
		$previous = getcwd();
		self::assertIsString($previous);
		$root = dirname(__DIR__);
		$client = sys_get_temp_dir() . '/consumer-provider-help-' .
			bin2hex(random_bytes(8));
		$child = $client . '/tools';
		$provider = $client . '/OldDatabase.php';
		$consumer = $client . '/RecordingConsumer.php';
		$ignored = $client . '/Ignored.php';

		mkdir($child, 0777, true);
		try
		{
			copy($root . '/Example/OldDatabase.php', $provider);
			copy(__DIR__ . '/Fixtures/RecordingConsumer.php', $consumer);
			file_put_contents(
				$ignored,
				'<?php /* class Ignored implements ProviderInterface {} */');
			self::assertTrue(chdir($child));
			$directory = getcwd();

			ob_start();
			try
			{
				$processor = new Processor([], []);
				$processor->help();
			}
			finally
			{
				$output = ob_get_clean();
			}

			self::assertSame($directory, getcwd());
			self::assertIsString($output);
			self::assertStringContainsString(
				'available providers: OldDatabase' . PHP_EOL,
				$output);
			$consumerName = Fixtures\RecordingConsumer::class;
			self::assertStringContainsString(
				'available consumers: ' . $consumerName . PHP_EOL,
				$output);
		}
		finally
		{
			chdir($previous);
			foreach ([$provider, $consumer, $ignored] as $file)
			{
				if (is_file($file) === true)
				{
					unlink($file);
				}
			}
			rmdir($child);
			rmdir($client);
		}
	}
}
