<?php
declare(strict_types=1);

namespace CharlesRothDotNet\Alfred;

class CsvFileArray {
   private string $errorMessage = "";
   private array  $rows;
   private array  $keys;

   function __construct() {
   }

   public function loadfile(string $filename, string $sep=""): bool {
      $fp = fopen($filename, "r");
      if ($fp    === false)  { $this->errorMessage = "Cannot find file $filename";     return false; }
      $line0 = fgets($fp);
      if ($line0 === false)  { $this->errorMessage = "Unable to read file $filename";  return false; }

      if ($sep != "") $separator = $sep;
      else            $separator = str_contains($line0, "\t") ? "\t" : ",";

      $this->keys = str_getcsv($line0, $separator);
      $this->keys[0] = $this->stripLeadingBadChars($this->keys[0]); // byte-order mark, '#', etc.
      $keyCount = count($this->keys);

      $this->rows = [];
      while ( ($fields = fgetcsv($fp, 0, $separator)) !== false) {
         $row = [];
         for ($i=0;   $i < $keyCount;  ++$i) {
            $row[$this->keys[$i]] = trim($fields[$i] ?? '');
         }
         $this->rows[] = $row;
      }
      return true;
   }

   public function getRows(): array {
      return $this->rows;
   }

   public function removeRow(int $key): void {
      unset($this->rows[$key]);
   }

   public function getRowKeys(): array {
      return $this->keys;
   }

   private function stripLeadingBadChars(string $line): string {  // non-ascii, and leading '#'
      for ($i=0;   $i < strlen($line);   ++$i) {
         $char = $line[$i];
         if (ord($char) < 128  &&  $char != '#')  return substr($line, $i);
      }
      return "";
   }
}