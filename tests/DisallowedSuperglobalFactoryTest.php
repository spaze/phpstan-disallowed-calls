<?php
declare(strict_types = 1);

namespace Spaze\PHPStan\Rules\Disallowed;

use Generator;
use PHPStan\ShouldNotHappenException;
use PHPStan\Testing\PHPStanTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class DisallowedSuperglobalFactoryTest extends PHPStanTestCase
{

	/**
	 * @throws ShouldNotHappenException
	 */
	public function testNonSuperglobalInConfig(): void
	{
		$this->expectException(ShouldNotHappenException::class);
		$this->expectExceptionMessageMatches('~\$foo is not a superglobal variable~');
		self::getContainer()->getByType(DisallowedSuperglobalFactory::class)->getDisallowedVariables([['superglobal' => '$foo']]);
	}


	#[DataProvider('superglobalsProvider')]
	public function testSuperglobalInConfig(string $superglobal): void
	{
		$variables = self::getContainer()->getByType(DisallowedSuperglobalFactory::class)->getDisallowedVariables([['superglobal' => $superglobal]]);
		$this->assertSame($superglobal, $variables[0]->getVariable());
	}


	/**
	 * @return Generator<int, array{0:string}>
	 */
	public static function superglobalsProvider(): Generator
	{
		yield ['$GLOBALS'];
		yield ['$_SERVER'];
		yield ['$_GET'];
		yield ['$_POST'];
		yield ['$_FILES'];
		yield ['$_COOKIE'];
		yield ['$_SESSION'];
		yield ['$_REQUEST'];
		yield ['$_ENV'];
	}


	public static function getAdditionalConfigFiles(): array
	{
		return [
			__DIR__ . '/../extension.neon',
		];
	}

}
