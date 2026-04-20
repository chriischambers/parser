<?php

namespace Laravie\Parser\Xml\TestCase;

use Laravie\Parser\Xml\Document;
use Laravie\Parser\Xml\Reader;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ReaderTest extends TestCase
{
    /**
     * Test Laravie\Parser\Xml\Reader::extract() method.
     */
    #[Test]
    public function it_can_extract_document()
    {
        $xml = '<xml><foo>foobar</foo></xml>';

        $document = new Document;
        $stub = new Reader($document);
        $output = $stub->extract($xml);

        $this->assertInstanceOf('\Laravie\Parser\Xml\Document', $output);
    }

    /**
     * Test Laravie\Parser\Xml\Reader::load() method.
     */
    #[Test]
    public function it_can_load_document()
    {
        $document = new Document;
        $stub = new Reader($document);
        $output = $stub->load(__DIR__.'/stubs/foo.xml');

        $this->assertInstanceOf('\Laravie\Parser\Xml\Document', $output);
    }

    /**
     * Test Laravie\Parser\Xml\Reader::load() method.
     */
    #[Test]
    public function it_throws_exception_when_loading_a_none_existing_file()
    {
        $this->expectException('Laravie\Parser\FileNotFoundException');

        $document = new Document;
        $stub = new Reader($document);
        $output = $stub->local('');
    }

    /**
     * Test Laravie\Parser\Xml\Reader::load() method.
     */
    #[Test]
    public function it_throws_exception_when_content_is_not_a_valid_xml_on_load()
    {
        $this->expectException('Laravie\Parser\InvalidContentException');

        $document = new Document;
        $stub = new Reader($document);
        $output = $stub->load(__DIR__.'/stubs/invalid.xml');
    }

    /**
     * Test Laravie\Parser\Xml\Reader::extract() method throws exception.
     */
    #[Test]
    public function it_throws_exception_when_content_is_not_a_valid_xml_on_extract()
    {
        $this->expectException('Laravie\Parser\InvalidContentException');

        $xml = '<xml><foo>foobar<foo></xml>';

        $document = new Document;
        $stub = new Reader($document);
        $output = $stub->extract($xml);
    }
}
