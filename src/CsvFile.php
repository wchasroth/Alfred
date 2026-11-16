<?php
declare(strict_types=1);

namespace CharlesRothDotNet\Alfred;

class CsvFile {
   private string $errorMessage = "";
   private bool   $isTsv = false;
   private array  $rows;
   private array  $keys;
   private bool   $outputTsv = false;

   function __construct() {
   }

   public function loadfile(string $filename, bool $debug=false, string $sep=""): bool {
      $fp = fopen($filename, "r");
      if ($fp    === false)  { $this->errorMessage = "Cannot find file $filename";     return false; }
      $line1 = fgets($fp);
      if ($line1 === false)  { $this->errorMessage = "Unable to read file $filename";  return false; }
      $this->isTsv = Str::contains($line1, "\t");
      if ($sep != "") $separator = $sep;
      else            $separator = $this->isTsv ? "\t" : ",";
      rewind($fp);

      $this->keys = fgetcsv($fp, 0, $separator);
      $this->keys[0] = $this->stripLeadingBadChars($this->keys[0]); // byte-order mark, '#', etc.
      $keyCount = count($this->keys);
      rewind($fp);

      $counter = 0;
      $this->rows = [];
      while ( ($fields = fgetcsv($fp, 0, $separator)) !== false) {
         ++$counter;
         if ($debug) fwrite(STDERR, "$counter\n");
         $row = [];
#        for ($i=0;   $i<count($fields)  &&  $i < $keyCount;  ++$i) {
         for ($i=0;   $i < $keyCount;  ++$i) {
            $row[$this->keys[$i]] = trim($fields[$i] ?? '');
         }
         $this->rows[] = $row;
      }
      return true;
   }

   public function getRowCount(): int {
      return count($this->rows);
   }

   public function getRow(int $i): array {
      return $this->rows[$i];
   }

   public function getKeys(): array {
      return $this->keys;
   }

   public function exitWithError(): void {
      fwrite(STDERR, $this->errorMessage . "\n");
      exit(1);
   }

   public function isTsv(): bool {
      return $this->isTsv;
   }

   public function isCsv(): bool {
      return ! $this->isTsv;
   }

   public function outputAsTsv() {
      return $this->outputTsv;
   }

   public function extractFlags (array $argv): array {
      $result = [];
      foreach ($argv as $arg) {
         if      ($arg === "-t")  $this->outputTsv = true;
         else if ($arg === "-c")  $this->outputTsv = false;
         else $result[] = $arg;
      }
      return $result;
   }

   public function makeOutputRow(array $row): string {
      $output = [];
      foreach ($row as $field) {
         $output[] = (! $this->outputTsv  &&  Str::contains($field, ','))
            ? '"' . $field . '"'
            :       $field;
      }
      return Str::join($output, $this->outputTsv ? "\t" : ",");
   }

   private function stripLeadingBadChars(string $line): string {  // non-ascii, and leading '#'
      for ($i=0;   $i < strlen($line);   ++$i) {
         $char = $line[$i];
         if (ord($char) < 128  &&  $char != '#')  return substr($line, $i);
      }
      return "";
   }
}