<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;

use CharlesRothDotNet\Alfred\CsvFileArray;

class CsvFileArrayTest extends TestCase {

   #[Test]
   public function shouldLoadCsvFileData() {
      $tempFile = tempnam("", "");
      file_put_contents($tempFile, "a,b,c\n1,2,3\nx,y,z");
      $csv = new CsvFileArray();
      self::assertTrue ($csv->loadfile($tempFile));
      unlink($tempFile);

      $rows = $csv->getRows();
      self::assertEquals(2, count($rows));
      self::assertEquals("2", $rows[0]['b']);
      self::assertEquals("z", $rows[1]['c']);

      self::assertEquals(["a", "b", "c"], $csv->getRowKeys());

      $csv->removeRow(1);
      self::assertEquals(1, count($csv->getRows()));
   }

   #[Test]
   public function shouldLoadCsvFileData_spaceSeparated() {
      $tempFile = tempnam("", "");
      file_put_contents($tempFile, "a b c\n1 \"full moon\" 3\n");
      $csv = new CsvFileArray();
      self::assertTrue ($csv->loadfile($tempFile, " "));
      unlink($tempFile);

      $rows = $csv->getRows();
      self::assertEquals(1, count($rows));
      self::assertEquals("1",         $rows[0]['a']);;;
      self::assertEquals("full moon", $rows[0]['b']);;;
      self::assertEquals("3",         $rows[0]['c']);;;
   }

   #[Test]
   public function shouldFail_givenNonExistentFile() {
      $csv = new CsvFileArray();
      self::assertFalse($csv->loadfile("nonexistent.csv"));
   }

}