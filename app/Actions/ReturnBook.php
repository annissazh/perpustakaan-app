<?php

namespace App\Actions;

use App\Enums\BorrowingStatus;
use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReturnBook
{
    /**
     * Proses pengembalian (atau pencatatan buku hilang) dalam satu transaksi.
     */
    public function handle(Borrowing $borrowing, BorrowingStatus $status): Borrowing
    {
        return DB::transaction(function () use ($borrowing, $status): Borrowing {
            /** @var Borrowing $borrowing */
            $borrowing = Borrowing::query()
                ->whereKey($borrowing->id)
                ->lockForUpdate()
                ->firstOrFail();

            /** @var Book|null $book */
            $book = Book::query()
                ->whereKey($borrowing->book_id)
                ->lockForUpdate()
                ->first();

            if ($borrowing->return_date !== null || ! $borrowing->status->isActive()) {
                throw ValidationException::withMessages([
                    'status' => 'Buku ini sudah dikembalikan atau statusnya tidak valid.',
                ]);
            }

            if ($status !== BorrowingStatus::Lost) {
                // Buku fisik kembali ke rak, sehingga stok tersedia bertambah satu.
                $book?->increment('available_stock');
            }

            $borrowing->update([
                'return_date' => now()->startOfDay(),
                'status' => $status,
            ]);

            return $borrowing->refresh();
        });
    }
}