<?php

/**
 * ProviderInterface.php
 *
 * Version:     1.1.0
 * Author:      James John McGuire
 * Author URI:  http://www.digitalzenworks.com/
 * PHP version  8.1.1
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

define('BASE_PATH', __DIR__);

/**
 * Processor
 */
class Processor
{
	/**
	 * Log file
	 *
	 * @var string|null
	 */
	public $logFile = null;

	/**
	 * Consumers
	 *
	 * @var string[]|null
	 */
	public $consumers = null;

	/**
	 * Providers
	 *
	 * @var string[]|null
	 */
	public $providers = null;

	/**
	 * Constructor
	 *
	 * @param string[] $providerClassNames The names of the provider classes.
	 * @param string[] $consumerClassNames The names of the consumer classes.
	 *
	 * @return void
	 */
	public function __construct(
		array $providerClassNames,
		array $consumerClassNames)
	{
		$this->consumers = $consumerClassNames;
		$this->providers = $providerClassNames;
	}

	/**
	 * Shows the CLI usage and adapters declared in the parent directory.
	 *
	 * @return void
	 */
	public function help()
	{
		$providers = [];
		$consumers = [];
		$providerInterface = strtolower(ProviderInterface::class);
		$consumerInterface = strtolower(ConsumerInterface::class);
		$files = glob('../*.php');
		if ($files === false)
		{
			$files = [];
		}

		foreach ($files as $file)
		{
			$adapter = self::readAdapterDeclaration($file);
			if ($adapter === null)
			{
				continue;
			}

			$interfaces = $adapter['interfaces'];
			if (in_array('providerinterface', $interfaces, true) === true ||
				in_array($providerInterface, $interfaces, true) === true)
			{
				$providers[] = $adapter['name'];
			}
			if (in_array('consumerinterface', $interfaces, true) === true ||
				in_array($consumerInterface, $interfaces, true) === true)
			{
				$consumers[] = $adapter['name'];
			}
		}

		echo 'usage: dzwcp-process <provider> <consumer>' . PHP_EOL;
		echo 'available providers: ' . implode(', ', $providers) . PHP_EOL;
		echo 'available consumers: ' . implode(', ', $consumers) . PHP_EOL;
	}
	/**
	 * Function process
	 *
	 * @return void
	 *
	 * @throws \InvalidArgumentException If an adapter cannot process data.
	 */
	public function process()
	{
		echo "Processing...\r\n";
		$clientPath = realpath(BASE_PATH . '/../../../..');

		if (empty($this->providers) === false)
		{
			foreach ($this->providers as $providerName)
			{
				$providerFileName = $this->getClassBaseName($providerName);
				$providerFilePath =
					$clientPath . '/' . $providerFileName . '.php';
				include_once "$providerFilePath";
				$provider = new $providerName();

				foreach ($this->consumers ?? [] as $consumerName)
				{
					$consumerFileName = $this->getClassBaseName($consumerName);
					$consumerFilePath =
						$clientPath . '/' . $consumerFileName . '.php';
					include_once "$consumerFilePath";
					$consumer = new $consumerName();

					$provide = [$provider, 'process'];
					$consume = [$consumer, 'process'];
					if (is_callable($provide) === false)
					{
						throw new \InvalidArgumentException(
							"Provider $providerName has no callable process() method.");
					}

					if (is_callable($consume) === false)
					{
						throw new \InvalidArgumentException(
							"Consumer $consumerName has no callable process() method.");
					}

					$data = $provide();
					$consume($data);
				}
			}
		}
	}

	/**
	 * Reads a named class and its declared interfaces without loading the file.
	 *
	 * @param string $file The PHP file to inspect.
	 *
	 * @return array{name: string, interfaces: list<string>}|null
	 */
	private static function readAdapterDeclaration(string $file): ?array
	{
		if (is_file($file) === false || is_readable($file) === false)
		{
			return null;
		}

		$contents = file_get_contents($file);
		if ($contents === false)
		{
			return null;
		}

		$code = self::stripNonCodeTokens($contents);
		$classPattern = '/\bclass\s+([^\s{]+)\s+' .
			'(?:extends\s+[^\s{]+\s+)?implements\s+([^{};]+)\{/i';
		if (preg_match($classPattern, $code, $class) !== 1)
		{
			return null;
		}

		$name = $class[1];
		if (preg_match('/\bnamespace\s+([^\s;{]+)\s*[;{]/i', $code, $ns) === 1)
		{
			$name = $ns[1] . '\\' . $name;
		}

		$interfaces = [];
		foreach (explode(',', $class[2]) as $interface)
		{
			$interfaces[] = strtolower(trim($interface, " \t\r\n\\"));
		}

		return ['name' => $name, 'interfaces' => $interfaces];
	}
	/**
	 * Removes comments, literal strings, and inline HTML before scanning.
	 *
	 * @param string $contents The PHP source to scan.
	 *
	 * @return string The source with non-code tokens replaced by spaces.
	 */
	private static function stripNonCodeTokens(string $contents): string
	{
		$code = '';
		$ignoredTokens =
		[
			T_COMMENT,
			T_DOC_COMMENT,
			T_INLINE_HTML,
			T_CONSTANT_ENCAPSED_STRING,
			T_ENCAPSED_AND_WHITESPACE
		];
		foreach (token_get_all($contents) as $token)
		{
			if (is_array($token) === false)
			{
				$code .= $token;
				continue;
			}

			if (in_array($token[0], $ignoredTokens, true) === true)
			{
				$code .= ' ';
				continue;
			}

			$code .= $token[1];
		}

		return $code;
	}

	/**
	 * Extracts the unqualified class name.
	 *
	 * @param string $classNamespace The class name with its namespace.
	 *
	 * @return string The unqualified class name.
	 */
	private function getClassBaseName(string $classNamespace) : string
	{
		$classParts = explode('\\', $classNamespace);

		$length = count($classParts);
		$baseClass = $classParts[$length - 1];

		return $baseClass;
	}
}
