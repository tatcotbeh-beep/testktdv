<?php

namespace MisaImport\Controllers;

use MisaImport\Core\Controller;
use MisaImport\Services\ChungTuTransformer;
use Throwable;

class ReviewController extends Controller
{
    public function index(): void
    {
        $batchId = $this->currentBatchId();
        $transformer = new ChungTuTransformer($this->pdo);
        $populateError = '';
        $ready = [];

        if ($batchId > 0) {
            try {
                $ready = $transformer->populateStaging($batchId);
            } catch (Throwable $e) {
                $populateError = $e->getMessage();
                $ready = $transformer->getStagingRows($batchId);
            }
        } else {
            $transformer->clearAllStaging();
        }

        $invoiceTotalsDisplay = $transformer->buildDisplayTotals($ready);

        $this->view('hoadon/review', compact('batchId', 'populateError', 'ready', 'invoiceTotalsDisplay'));
    }
}
