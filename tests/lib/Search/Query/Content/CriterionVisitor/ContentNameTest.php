<?php

/**
 * @copyright Copyright (C) Ibexa AS. All rights reserved.
 * @license For full copyright and license information view LICENSE file distributed with this source code.
 */
declare(strict_types=1);

namespace Ibexa\Tests\Solr\Search\Query\Content\CriterionVisitor;

use Ibexa\Contracts\Core\Repository\Values\Content\Query\Criterion;
use Ibexa\Contracts\Solr\Query\CriterionVisitor;
use Ibexa\Solr\Query\Content\CriterionVisitor\ContentName;
use Ibexa\Tests\Solr\Search\Query\BaseCriterionVisitorTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(ContentName::class)]
final class ContentNameTest extends BaseCriterionVisitorTestCase
{
    /**
     * @return iterable<string, array{string, Criterion}>
     */
    public static function provideDataForTestVisit(): iterable
    {
        yield 'one word' => ['meta_content__name_s:"car"', new Criterion\ContentName('car')];
        yield 'two words' => ['meta_content__name_s:"sports car"', new Criterion\ContentName('sports car')];
        yield 'quotes and backslash' => ['meta_content__name_s:"a \"b\" \'c\' d:\\\\e"', new Criterion\ContentName('a "b" \'c\' d:\e')];
        yield 'word with a meaning in queries' => ['meta_content__name_s:"NOT"', new Criterion\ContentName('NOT')];
        yield 'every name' => ['meta_content__name_s:*', new Criterion\ContentName('*')];
        yield 'wildcard' => ['meta_content__name_s:Spo*t*', new Criterion\ContentName('Spo*t*')];
        yield 'two words with wildcard' => ['meta_content__name_s:sports\ c*', new Criterion\ContentName('sports c*')];
        yield 'brackets with wildcard' => ['meta_content__name_s:\[draft\]*', new Criterion\ContentName('[draft]*')];
        yield 'path with wildcard' => ['meta_content__name_s:c\:\\\\*', new Criterion\ContentName('c:\*')];
        yield 'slash with wildcard' => ['meta_content__name_s:\/news\/*', new Criterion\ContentName('/news/*')];
        yield 'question mark with wildcard' => ['meta_content__name_s:what\?*', new Criterion\ContentName('what?*')];
    }

    protected function getVisitor(): CriterionVisitor
    {
        return new ContentName();
    }

    protected function getSupportedCriterion(): Criterion
    {
        return new Criterion\ContentName('car');
    }
}
