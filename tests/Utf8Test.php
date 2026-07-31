<?php

/*
 * This file is part of Utf8.
 *     (c) Fabrice de Stefanis / https://github.com/fab2s/Utf8
 * This source file is licensed under the MIT license which you will
 * find in the LICENSE file or at https://opensource.org/licenses/MIT
 */

namespace fab2s\Utf8\Tests;

use fab2s\Utf8\Utf8;
use Normalizer;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

/**
 * Class Utf8Test
 */
#[CoversClass(Utf8::class)]
class Utf8Test extends TestCase
{
    #[DataProvider('strrposData')]
    public function test_strrpos(string $haystack, string $needle, ?int $offset, $expected)
    {
        $this->assertSame($expected, Utf8::strrpos($haystack, $needle, $offset));
    }

    public static function strrposData()
    {
        return [
            [
                'haystack' => 'this 😘 is a € test worth much €!! 😘 ohoh',
                'needle'   => 'µ',
                'offset'   => null,
                'expected' => false,
            ],
            [
                'haystack' => 'this 😘 is a € test worth much €!! 😘 ohoh',
                'needle'   => '€',
                'offset'   => null,
                'expected' => 30,
            ],
            [
                'haystack' => 'this 😘 is a € test worth much €!! 😘 ohoh',
                'needle'   => '😘',
                'offset'   => 10,
                'expected' => 34,
            ],
            [
                'haystack' => 'this 😘 is a € test worth much €!! 😘 ohoh',
                'needle'   => '😘',
                'offset'   => -4,
                'expected' => 34,
            ],
            [
                'haystack' => '',
                'needle'   => 'µ',
                'offset'   => null,
                'expected' => false,
            ],
            [
                'haystack' => 'iñtërnâtiônàlizætiøn',
                'needle'   => 'æ',
                'offset'   => null,
                'expected' => 15,
            ],
        ];
    }

    #[DataProvider('strposData')]
    public function test_strpos(string $haystack, string $needle, ?int $offset, $expected)
    {
        $this->assertSame($expected, Utf8::strpos($haystack, $needle, $offset));
    }

    public static function strposData()
    {
        return [
            [
                'haystack' => 'this 😘 is a € test worth much €!! 😘 ohoh',
                'needle'   => 'µ',
                'offset'   => null,
                'expected' => false,
            ],
            [
                'haystack' => 'this 😘 is a € test worth much €!! 😘 ohoh',
                'needle'   => '€',
                'offset'   => null,
                'expected' => 12,
            ],
            [
                'haystack' => 'this 😘 is a € test worth much €!! 😘 ohoh',
                'needle'   => '😘',
                'offset'   => 10,
                'expected' => 34,
            ],
            [
                'haystack' => 'this 😘 is a € test worth much €!! 😘 ohoh',
                'needle'   => '😘',
                'offset'   => -4,
                'expected' => false,
            ],
            [
                'haystack' => 'this 😘 is a € test worth much €!! 😘 ohoh',
                'needle'   => '😘',
                'offset'   => -10,
                'expected' => 34,
            ],
            [
                'haystack' => '',
                'needle'   => 'µ',
                'offset'   => null,
                'expected' => false,
            ],
            [
                'haystack' => 'iñtërnâtiônàlizætiøn',
                'needle'   => 'æ',
                'offset'   => null,
                'expected' => 15,
            ],
        ];
    }

    public function test_strtoupper()
    {
        $string   = 'iñtërnâtiônàlizætiøn';
        $expected = 'IÑTËRNÂTIÔNÀLIZÆTIØN';
        $this->assertSame($expected, Utf8::strtoupper($string));
    }

    public function test_strtolower()
    {
        $string   = 'IÑTËRNÂTIÔNÀLIZÆTIØN';
        $expected = 'iñtërnâtiônàlizætiøn';
        $this->assertSame($expected, Utf8::strtolower($string));
    }

    #[DataProvider('ucfirstData')]
    public function test_ucfirst(string $string, string $expected)
    {
        $this->assertSame($expected, Utf8::ucfirst($string));
    }

    public static function ucfirstData()
    {
        return [
            [
                'string'   => 'ñtërnâtiônàlizætiøn',
                'expected' => 'Ñtërnâtiônàlizætiøn',
            ],
            [
                'string'   => ' ñtërnâtiônàlizætiøn',
                'expected' => ' ñtërnâtiônàlizætiøn',
            ],
            [
                'string'   => 'ñtërnâtiônàlizætiøn ñtërnâtiônàlizætiøn',
                'expected' => 'Ñtërnâtiônàlizætiøn ñtërnâtiônàlizætiøn',
            ],
            [
                'string'   => '',
                'expected' => '',
            ],
            [
                'string'   => 'ñ',
                'expected' => 'Ñ',
            ],
        ];
    }

    #[DataProvider('ucwordsData')]
    public function test_ucwords(string $string, string $expected)
    {
        $this->assertSame($expected, Utf8::ucwords($string));
    }

    public static function ucwordsData()
    {
        return [
            [
                'string'   => 'iñt ërn âti ônà liz æti øn',
                'expected' => 'Iñt Ërn Âti Ônà Liz Æti Øn',
            ],
            [
                'string'   => ' ñtërnâtiônàlizætiøn',
                'expected' => ' Ñtërnâtiônàlizætiøn',
            ],
            [
                'string'   => 'ñtërnâtiônàlizætiøn ñtërnâtiônàlizætiøn',
                'expected' => 'Ñtërnâtiônàlizætiøn Ñtërnâtiônàlizætiøn',
            ],
            [
                'string'   => '',
                'expected' => '',
            ],
            [
                'string'   => 'ñ',
                'expected' => 'Ñ',
            ],
        ];
    }

    #[DataProvider('hasUtf8Data')]
    public function test_has_utf8(string $string, bool $expected)
    {
        $this->assertSame($expected, Utf8::hasUtf8($string));
        $this->assertTrue(Utf8::isUtf8($string));
    }

    public static function hasUtf8Data()
    {
        return [
            [
                'string'   => 'ñtërnâtiônàlizætiøn',
                'expected' => true,
            ],
            [
                'string'   => 'abc',
                'expected' => false,
            ],
            [
                'string'   => "a\nb\tc",
                'expected' => false,
            ],
            [
                'string'   => "a\nb\tc 😘",
                'expected' => true,
            ],
        ];
    }

    #[DataProvider('ordData')]
    public function test_ord(string $char, $expected)
    {
        $num = Utf8::ord($char);
        $this->assertSame($expected, $num);

        if ($expected !== false) {
            $this->assertSame($char, Utf8::chr($num));
        }
    }

    #[DataProvider('ordData')]
    public function test_ord_compat(string $char, $expected)
    {
        $strLen = strlen($char);
        $num    = Utf8::ordCompat($char, $strLen);
        $this->assertSame($expected, $num);

        if ($expected !== false) {
            $this->assertSame($char, Utf8::chr($num));
        }
    }

    public static function ordData(): array
    {
        return [
            [
                'char'     => '',
                'expected' => false,
            ],
            [
                'char'     => ' ',
                'expected' => 32,
            ],
            [
                'char'     => "\0",
                'expected' => 0,
            ],
            [
                'char'     => 'a',
                'expected' => 97,
            ],
            [
                'char'     => 'ñ',
                'expected' => 241,
            ],
            [
                'char'     => '₧',
                'expected' => 8359,
            ],
            [
                'char'     => '🍵',
                'expected' => 127861,
            ],
        ];
    }

    #[DataProvider('chrData')]
    public function test_chr(int $num, $expected)
    {
        $char = Utf8::chr($num);
        $this->assertSame($expected, $char);

        if ($expected !== false) {
            $this->assertSame($num, Utf8::ord($char));
        }
    }

    public static function chrData(): array
    {
        return [
            [
                'num'      => 32,
                'expected' => ' ',
            ],
            [
                'num'      => 0,
                'expected' => "\0",
            ],
            [
                'num'      => 97,
                'expected' => 'a',
            ],
            [
                'num'      => 241,
                'expected' => 'ñ',
            ],
            [
                'num'      => 8359,
                'expected' => '₧',
            ],
            [
                'num'      => 127861,
                'expected' => '🍵',
            ],
            [
                'num'      => 123456789123456789,
                'expected' => false,
            ],
        ];
    }

    public function test_strlen()
    {
        $string   = 'Iñtërnâtiônàlizætiøn';
        $expected = 20;
        $this->assertSame($expected, Utf8::strlen($string));
    }

    #[DataProvider('replaceMb4Data')]
    public function test_replace_mb4(string $string, string $expected)
    {
        $this->assertSame($expected, Utf8::replaceMb4($string));
    }

    public static function replaceMb4Data(): array
    {
        return [
            // string, expected
            ['this is a test with an emoji!! 😘 ohoh', 'this is a test with an emoji!!  ohoh'],
            ['this is a test with many 🍵🍶 emoji!! 🍷🍸 ahah', 'this is a test with many  emoji!!  ahah'],
        ];
    }

    public function test_normalize()
    {
        if (! class_exists(Normalizer::class)) {
            $this->markTestSkipped('ext-intl is required to normalize');
        }

        Utf8::support();
        $this->assertTrue(Utf8::normalizerSupport());

        $nfc = "\u{00e9}";  // é as a single code point
        $nfd = "e\u{0301}"; // e + combining acute accent

        $this->assertSame($nfc, Utf8::normalize($nfd));
        $this->assertSame($nfc, Utf8::normalize($nfd, Utf8::NORMALIZE_NFC));
        $this->assertSame($nfd, Utf8::normalize($nfc, Utf8::NORMALIZE_NFD));
    }

    public function test_normalize_without_normalizer_support()
    {
        $nfd = "e\u{0301}";

        $this->assertFalse(Utf8::normalizerSupport(true));

        // without the normalizer, the input is returned untouched
        $this->assertSame($nfd, Utf8::normalize($nfd));

        Utf8::support();
        $this->assertSame(class_exists(Normalizer::class), Utf8::normalizerSupport());
    }

    public function test_ord_and_chr_compat_fallbacks()
    {
        // mbstring always provides mb_ord/mb_chr, the compat paths are only
        // reachable by pretending it does not
        (new ReflectionProperty(Utf8::class, 'ordSupport'))->setValue(null, false);

        try {
            $this->assertSame(128536, Utf8::ord('😘'));
            $this->assertSame('😘', Utf8::chr(128536));
            $this->assertFalse(Utf8::chr(0x110000));
        } finally {
            Utf8::support();
        }
    }
}
