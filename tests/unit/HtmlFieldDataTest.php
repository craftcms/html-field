<?php

namespace craftcms\htmlfieldtests\unit;

use Codeception\Attribute\DataProvider;
use Codeception\Test\Unit;
use craft\htmlfield\HtmlFieldData;

class HtmlFieldDataTest extends Unit
{
    #[DataProvider('plainTextProvider')]
    public function testPlainTextHasNoMarkdownEscapes(string $html, string $expected): void
    {
        self::assertSame($expected, HtmlFieldData::toPlainText($html));
        self::assertSame($expected, (new HtmlFieldData($html))->getPlainText());
    }

    public static function plainTextProvider(): array
    {
        return [
            'asterisk' => ['<p>Expert*innen</p>', 'Expert*innen'],
            'pipe with spaces' => ['<p>A | B</p>', 'A | B'],
            'pipe without spaces' => ['<p>A|B</p>', 'A|B'],
            'underscores and brackets' => ['<p>snake_case_name, [note] see [1]</p>', 'snake_case_name, [note] see [1]'],
            'backslashes' => ['<p>C:\\path\\file and a\\*b</p>', 'C:\\path\\file and a\\*b'],
            'inside unwrapped inline elements' => [
                '<p><strong>Bold*</strong> and <em>_em_</em> <a href="https://craftcms.com">link [x]</a></p>',
                'Bold* and _em_ link [x]',
            ],
            'line-leading markers' => [
                '<h2># Hashtag</h2><p>1. Not a list</p><p>- dash</p><p>+ plus</p><p>-- double</p>',
                "# Hashtag\n\n1. Not a list\n\n- dash\n\n+ plus\n\n-- double",
            ],
            'list items' => ['<ul><li>one *a*</li><li>two_b</li></ul>', "- one *a*\n- two_b"],
            'HTML5 elements' => ['<p>Find <mark>this*</mark> in <time>2026</time></p>', 'Find this* in 2026'],
            'entities' => ['<p>Foo &amp; Bar &lt;tag&gt;</p>', 'Foo & Bar <tag>'],
            'whitespace and empty paragraphs' => ['<p>a  <span>b</span>   </p><p>   </p><p>last</p>', "a b\n\nlast"],
            'nonbreaking spaces' => ["<p>10&nbsp;000 and 5\u{202F}%\n\tnext</p>", "10\u{00A0}000 and 5\u{202F}% next"],
            'trailing nonbreaking spaces' => ['<p>Hello&nbsp;</p><p>&nbsp;<span></span></p><p>last</p>', "Hello\n\nlast"],
        ];
    }

    public function testMarkdownStillEscapes(): void
    {
        self::assertSame('Expert\\*innen and snake\\_case', (new HtmlFieldData('<p>Expert*innen and snake_case</p>'))->getMarkdown());
    }
}
