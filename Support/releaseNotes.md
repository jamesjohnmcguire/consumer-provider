# ConsumerProvider 1.3.0

## What changed

- Restricted `dzwcp-process` to terminal use. Web requests now receive HTTP 404.
- Restored the legacy Windows and shell launchers by forwarding them to `dzwcp-process` and preserving its exit status.
- Added clear errors for adapters without a callable `process()` method.
- Fixed `Processor::help()` to list adapters declared in the parent directory without loading their files or changing the working directory.

## Updating from 1.2.x

Run the installed command from your Composer project directory. Pass the provider class first and the consumer class second.

```sh
php vendor/bin/dzwcp-process "Some\Namespace\ProviderClass" "Some\Namespace\ConsumerClass"
```

Move any HTTP-based invocation to the terminal command. The package continues to support PHP 7.4 and 8.x.

## Development checks

CI tests a Composer consumer install on PHP 7.4 and runs PHPUnit on PHP 8.4, 8.5, and 8.6. Both local build scripts require PHPStan, PHP_CodeSniffer, PHPMD, and PHPUnit to pass.
