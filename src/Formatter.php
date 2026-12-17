<?php
namespace Liman\Toolkit;

class Formatter
{
	/**
	 * Text string
	 *
	 * @var string
	 */
	private $text;

	/**
	 * Text attributes
	 *
	 * @var array
	 */
	private $attributes;

	/**
	 * Initialize class.
	 *
	 * @param  string  $text
	 * @param  array   $attributes
	 * @return void
	 */
	public function __construct(string $text, array $attributes = [])
	{
		$this->text = $text;
		$this->attributes = $attributes;
	}

	/**
	 * Process formatter.
	 *
	 * @return string
	 */
	public function process()
	{
		// One pass over the template: a substituted value is never scanned
		// again, so a value containing another placeholder (":name:" is
		// inserted unescaped) cannot be expanded and break out of its quotes.
		$attributes = $this->attributes;
		$this->text = preg_replace_callback(
			'/@\{:([A-Za-z0-9_]+)\}|\{:([A-Za-z0-9_]+)\}|:([A-Za-z0-9_]+):/',
			function (array $match) use ($attributes) {
				if (
					($match[1] ?? '') !== '' &&
					array_key_exists($match[1], $attributes)
				) {
					return $this->clean((string) $attributes[$match[1]]);
				}
				if (
					($match[2] ?? '') !== '' &&
					array_key_exists($match[2], $attributes)
				) {
					return $this->cleanWithoutQuotes(
						(string) $attributes[$match[2]]
					);
				}
				if (
					($match[3] ?? '') !== '' &&
					array_key_exists($match[3], $attributes)
				) {
					return (string) $attributes[$match[3]];
				}
				return $match[0];
			},
			$this->text
		);
		return $this->text;
	}

	/**
	 * Clean attributes without quotes.
	 *
	 * @param  string  $value
	 * @return string
	 */
	private function cleanWithoutQuotes($value)
	{
		return preg_replace(
			'/^(\'(.*)\'|"(.*)")$/',
			'$2$3',
			$this->clean($value)
		);
	}

	/**
	 * Clean attributes.
	 *
	 * @param  string  $value
	 * @return string
	 */
	private function clean($value)
	{
		return escapeshellcmd(escapeshellarg($value));
	}

	/**
	 * Handle static call
	 *
	 * @param  string  $text
	 * @param  array   $attributes
	 * @return self
	 */
	public static function run(string $text, array $attributes = [])
	{
		return (new self($text, $attributes))->process();
	}
}
