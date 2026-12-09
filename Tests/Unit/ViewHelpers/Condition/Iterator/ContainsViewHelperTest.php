<?php

declare(strict_types=1);

namespace Zwo3\NewsletterSubscribe\Tests\Unit\ViewHelpers\Condition\Iterator;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use Zwo3\NewsletterSubscribe\ViewHelpers\Condition\Iterator\ContainsViewHelper;

final class ContainsViewHelperTest extends UnitTestCase
{
    #[Test]
    public function verdictIsTrueWhenArrayHaystackContainsNeedle(): void
    {
        $renderingContext = $this->createStub(RenderingContextInterface::class);

        self::assertTrue(
            ContainsViewHelper::verdict(
                ['haystack' => ['gender', 'firstName'], 'needle' => 'gender', 'considerKeys' => false],
                $renderingContext
            )
        );
    }

    #[Test]
    public function verdictIsFalseWhenArrayHaystackDoesNotContainNeedle(): void
    {
        $renderingContext = $this->createStub(RenderingContextInterface::class);

        self::assertFalse(
            ContainsViewHelper::verdict(
                ['haystack' => ['firstName', 'lastName'], 'needle' => 'gender', 'considerKeys' => false],
                $renderingContext
            )
        );
    }

    #[Test]
    public function verdictIsTrueWhenStringHaystackContainsNeedle(): void
    {
        $renderingContext = $this->createStub(RenderingContextInterface::class);

        self::assertTrue(
            ContainsViewHelper::verdict(
                ['haystack' => 'gender,firstName', 'needle' => 'gen'],
                $renderingContext
            )
        );
    }

    #[Test]
    public function verdictIsFalseForEmptyHaystack(): void
    {
        $renderingContext = $this->createStub(RenderingContextInterface::class);

        self::assertFalse(
            ContainsViewHelper::verdict(
                ['haystack' => [], 'needle' => 'gender', 'considerKeys' => false],
                $renderingContext
            )
        );
    }
}
