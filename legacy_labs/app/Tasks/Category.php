<?php

declare(strict_types=1);

namespace App\Tasks;

class Category
{
    /**
     * @param  array<int, Book>  $books
     */
    public function __construct(
        public int $category_id,
        public string $name,
        public array $books = []
    ) {}

    public function addBook(Book $book): void
    {
        $this->books[] = $book;
    }

    public function removeBook(int $id): bool
    {
        foreach ($this->books as $index => $book) {
            if ($book->id === $id) {
                unset($this->books[$index]);
                $this->books = array_values($this->books);

                return true;
            }
        }

        return false;
    }

    public function searchBook(string $title): ?Book
    {
        foreach ($this->books as $book) {
            if (mb_stripos($book->title, $title) !== false) {
                return $book;
            }
        }

        return null;
    }
}
