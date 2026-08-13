<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        return view('faq', ['faqs' => $this->faqs()]);
    }

    /**
     * @return array<int, array{question: string, answer: string}>
     */
    private function faqs(): array
    {
        return [
            [
                'question' => 'What do chemical purity grades like ACS, AR, GR, HPLC, and Technical mean?',
                'answer' => "These grades describe how pure a chemical is and what impurities are controlled for, which determines what it's safe to use for. ACS (American Chemical Society) and AR (Analytical Reagent) grades meet strict purity standards for quantitative analysis. GR (Guaranteed Reagent) is comparable, high-purity lab-grade material. HPLC grade is purified and filtered specifically to avoid interfering with chromatography results — using a lower grade in an HPLC system can damage columns or skew results. Technical grade is the least refined and is meant for industrial or non-analytical use, not for lab analysis. Always match the grade to your method's documented requirements rather than assuming a higher grade is automatically 'better' for your use case — it usually just costs more.",
            ],
            [
                'question' => 'What is a CAS number and why does it matter when ordering a chemical?',
                'answer' => 'A CAS Registry Number is a unique numeric identifier assigned by the Chemical Abstracts Service to a specific chemical substance — for example, 64-17-5 is always ethanol, regardless of the trade name or manufacturer on the label. Ordering by CAS number (rather than by product name alone) avoids confusion between chemicals with similar names, different hydrate/salt forms of the same compound, or region-specific naming. You can search this catalog directly by CAS number.',
            ],
            [
                'question' => 'How do I choose the right analytical balance for my lab?',
                'answer' => "The key spec is readability — the smallest mass increment the balance displays, commonly 0.1mg (analytical balances), 1mg, or 0.01g (precision/top-loading balances). Analytical balances (0.1mg readability) are used for quantitative chemical analysis, formulation, and QC work where small mass differences matter, and typically require a draft shield and a stable, vibration-free bench. Precision or top-loading balances (1mg–0.01g) suit general lab weighing, teaching labs, and bulk sample prep where that level of resolution isn't needed. Also check the balance's capacity (maximum weighable mass) — a higher-readability balance usually has a lower maximum capacity.",
            ],
            [
                'question' => 'Do you provide MSDS/SDS for the chemicals you sell?',
                'answer' => "Yes. Where a Material Safety Data Sheet (MSDS/SDS) is available for a chemical product, it can be downloaded directly from that product's page. If a product page doesn't show a download link, contact us and we'll provide the current MSDS/SDS on request before you order.",
            ],
            [
                'question' => 'Do you ship lab equipment and chemicals nationwide in Pakistan?',
                'answer' => "Yes, we deliver nationwide across Pakistan, with shipping cost calculated by destination province at checkout. Some chemicals are subject to courier or regulatory shipping restrictions and are flagged as restricted on their product page — these may require additional verification before dispatch. Contact us if you're ordering a restricted item in bulk or need shipment timing for a specific city.",
            ],
            [
                'question' => 'Do you sell to individuals, or only to institutions and companies?',
                'answer' => "Both. We serve individual researchers and students as well as universities, hospitals, research institutes, and QC/industrial labs — guest checkout is available and you don't need an institutional account to order. For recurring institutional or bulk orders, contact us directly for a formal quotation and invoicing.",
            ],
            [
                'question' => 'What payment methods do you accept?',
                'answer' => 'Cash on Delivery (COD) is available on every order. Online payment (cards, JazzCash, EasyPaisa) via Safepay is offered where enabled at checkout. We never see or store your card details — online payments are processed directly by the payment gateway.',
            ],
            [
                'question' => 'How do I request a formal quotation for a bulk or institutional order?',
                'answer' => "Use the 'Request a quote' link on any product page, which opens a pre-filled email with the product name and SKU, or email us directly with your item list, quantities, and institution details. We'll respond with pricing and, if needed, a formal quotation for procurement purposes.",
            ],
        ];
    }
}
