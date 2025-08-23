<?php

declare(strict_types=1);

namespace Tests\Unit;

use Tests\TestCase;
use Typesetterio\Typesetter\Config;
use Typesetterio\Typesetter\Contracts\Chapter;
use Typesetterio\Typesetter\Contracts\Event;
use Typesetterio\Typesetter\Contracts\Observer;
use Typesetterio\Typesetter\Events\ContentGenerating;
use Typesetterio\Typesetter\Events\CoverGenerated;
use Typesetterio\Typesetter\Events\CoverHtmlAdded;
use Typesetterio\Typesetter\Events\CoverImageAdded;
use Typesetterio\Typesetter\Events\Finished;
use Typesetterio\Typesetter\Events\FooterGenerated;
use Typesetterio\Typesetter\Events\InitializedMarkdown;
use Typesetterio\Typesetter\Events\PDFInitialized;
use Typesetterio\Typesetter\Events\PDFRendering;
use Typesetterio\Typesetter\Events\Starting;
use Typesetterio\Typesetter\Events\ThemeAdded;
use Typesetterio\Typesetter\Events\TOCGenerated;
use Typesetterio\Typesetter\Exception\ListenerInvalidException;
use Typesetterio\Typesetter\Typesetter;

class TypesetterTest extends TestCase
{
    public function testGeneratedCoverNoTocNoFooterNoContentFiles(): void
    {
        $theme = __DIR__ . '/../../assets/data/theme';
        $config = new Config([
            'theme' => $theme,
            'title' => 'A title',
            'author' => 'An author',
        ]);

        $typesetter = new Typesetter();
        $result = $typesetter->generate($config);

        self::assertNotEmpty($result); // the best I can try without really digging in

        // perhaps in the future would be nice to do a mock or spy to determine the default observers ran
    }

    public function testHtmlCoverWithTocNoTocHeaderWithFooterWithFiles(): void
    {
        $observerForParsed = new class extends \Typesetterio\Typesetter\Observers\Observer {
            public function __construct(public int $times = 0)
            {
            }

            public function parsed(Chapter $chapter): void
            {
                $this->times++;
            }
        };

        $theme = __DIR__ . '/../../assets/data/another-theme';
        $content = __DIR__ . '/../../assets/data/content';
        $config = new Config([
            'theme' => $theme,
            'content' => $content,
            'title' => 'The title',
            'author' => 'The author',
            'observers' => [
                $observerForParsed,
            ],
        ]);

        $typesetter = new Typesetter();

        $result = $typesetter->generate($config);

        self::assertNotEmpty($result);

        self::assertEquals(2, $observerForParsed->times);
    }

    public function testImageCover(): void
    {
        $observerForParsed = new class extends \Typesetterio\Typesetter\Observers\Observer {
            public function __construct(public int $times = 0)
            {
            }

            public function parsed(Chapter $chapter): void
            {
                $this->times++;
            }
        };

        $theme = __DIR__ . '/../../assets/data/theme';
        $content = __DIR__ . '/../../assets/data/content';
        $config = new Config([
            'theme' => $theme,
            'content' => $content,
            'title' => 'The title',
            'author' => 'The author',
            'observers' => [
                $observerForParsed,
            ],
        ]);

        $typesetter = new Typesetter();
        $result = $typesetter->generate($config);

        self::assertNotEmpty($result);

        self::assertEquals(2, $observerForParsed->times);
    }
}
