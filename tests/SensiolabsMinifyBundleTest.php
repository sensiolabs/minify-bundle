<?php

declare(strict_types=1);

/*
 * This file is part of the SensioLabs MinifyBundle package.
 *
 * (c) Simon André - Sensiolabs
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Sensiolabs\MinifyBundle\Tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use Sensiolabs\MinifyBundle\Minifier\MinifierInterface;
use Sensiolabs\MinifyBundle\Minify;
use Sensiolabs\MinifyBundle\SensiolabsMinifyBundle;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

#[CoversClass(SensiolabsMinifyBundle::class)]
class SensiolabsMinifyBundleTest extends KernelTestCase
{
    public function testMinifierInterface(): void
    {
        $this->assertFalse(self::getContainer()->has(Minify::class));
        $this->assertTrue(self::getContainer()->has(MinifierInterface::class));
    }

    /**
     * @param array<string, mixed> $minifyConfig
     */
    #[DataProvider('provideDownloadBinaryCases')]
    public function testDownloadBinary(bool $debug, array $minifyConfig, bool $expected): void
    {
        $container = new ContainerBuilder();
        $container->setParameter('kernel.debug', $debug);
        $container->setParameter('kernel.environment', 'test');
        $container->setParameter('kernel.project_dir', __DIR__);
        $container->setParameter('kernel.build_dir', __DIR__);

        $extension = (new SensiolabsMinifyBundle())->getContainerExtension();
        $this->assertNotNull($extension);
        $extension->load([['minify' => $minifyConfig]], $container);

        $this->assertSame($expected, $container->has('.sensiolabs_minify.minifier.minify_installer'));
        $this->assertSame($expected, $container->has('.sensiolabs_minify.command.minify_install'));
    }

    /**
     * @return iterable<string, array{bool, array<string, mixed>, bool}>
     */
    public static function provideDownloadBinaryCases(): iterable
    {
        yield 'default with debug' => [true, [], true];
        yield 'default without debug' => [false, [], false];
        yield 'enabled without debug' => [false, ['download_binary' => true], true];
        yield 'disabled with debug' => [true, ['download_binary' => false], false];
    }
}
