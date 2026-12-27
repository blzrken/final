<?php

class DashboardController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model('dashboardmodel');
    }

    public function index() {
        $summary = $this->model->getSummaryStats();
        $monthlySales = $this->model->getMonthlySalesTrend();
        $bestSelling = $this->model->getBestSellingProducts();

        $aiResult = $this->generateGeminiAnalysis($summary, $monthlySales, $bestSelling);

        $this->view('dashboard', [
            'summary' => $summary,
            'monthlySales' => $monthlySales,
            'bestSelling' => $bestSelling,
            'aiResult' => $aiResult,
            'flash' => $this->pullFlash(),
        ]);
    }

    private function generateGeminiAnalysis($summary, $monthlySales, $bestSelling) {
        $secrets = appSecrets();
        $apiKey = $secrets['gemini_api_key'];

        if ($apiKey === '') {
            return [
                'error' => 'Gemini API key is not configured in core/secrets.local.php.',
            ];
        }

        if (!function_exists('curl_init')) {
            return [
                'error' => 'PHP cURL extension is not enabled on this server.',
            ];
        }

        $payload = [
            'store' => 'OmniRead Systems (E-Readers & Digital Paper Tablets)',
            'currency' => 'MYR (RM)',
            'overall_summary' => $summary,
            'theme_1_monthly_sales_trend' => $monthlySales,
            'theme_2_best_selling_products' => $bestSelling,
        ];

        $prompt = "You are a business intelligence analyst for OmniRead Systems.\n"
            . "Analyze ONLY the real historical database JSON below. NEVER invent, estimate, or fabricate any numbers or products not in the JSON.\n\n"
            . "Return a valid JSON object with EXACTLY these four keys:\n"
            . "- sales_trend_summary: 2-3 sentence summary of Monthly Sales Trend (theme: Sales Performance Analysis), noting month-by-month revenue changes, highest/lowest months, and possible operational/demand reasons.\n"
            . "- sales_trend_points: array of 3 concise bullet insight strings referencing exact months, order counts, and RM revenue from theme_1_monthly_sales_trend.\n"
            . "- best_selling_summary: 2-3 sentence summary of Best-Selling Products (theme: Product Performance Analysis), identifying top products by units sold and revenue contribution and noting current stock levels.\n"
            . "- best_selling_points: array of 3 concise bullet insight strings referencing exact product names, units sold, RM revenue, and stock from theme_2_best_selling_products.\n\n"
            . "Database Data JSON:\n" . json_encode($payload, JSON_UNESCAPED_UNICODE);

        $requestBody = [
            'contents' => [[
                'parts' => [['text' => $prompt]]
            ]],
            'generationConfig' => [
                'responseMimeType' => 'application/json',
                'temperature' => 0.3,
            ],
        ];

        $models = ['gemini-2.5-flash', 'gemini-3.5-flash-lite', 'gemini-2.5-flash-lite'];
        $lastError = 'Gemini API could not generate analysis.';

        foreach ($models as $modelName) {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$modelName}:generateContent";
            $ch = curl_init($url);
            $options = [
                CURLOPT_POST => true,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'x-goog-api-key: ' . $apiKey,
                ],
                CURLOPT_POSTFIELDS => json_encode($requestBody),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 25,
            ];
            $caBundle = __DIR__ . '/../core/cacert.pem';
            if (!ini_get('curl.cainfo') && is_file($caBundle)) {
                $options[CURLOPT_CAINFO] = $caBundle;
            }
            curl_setopt_array($ch, $options);

            $response = curl_exec($ch);
            $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr = curl_error($ch);
            curl_close($ch);

            $decoded = is_string($response) ? json_decode($response, true) : null;
            $rawText = $decoded['candidates'][0]['content']['parts'][0]['text'] ?? null;

            if ($status >= 200 && $status < 300 && is_string($rawText) && $rawText !== '') {
                $parsed = json_decode(trim($rawText), true);
                if (is_array($parsed) && isset($parsed['sales_trend_summary'], $parsed['best_selling_summary'])) {
                    $parsed['model_used'] = $modelName;
                    return $parsed;
                }
            }

            if ($curlErr !== '') {
                $lastError = 'cURL error: ' . $curlErr;
            } else {
                $lastError = $decoded['error']['message'] ?? "HTTP $status from Gemini model $modelName.";
            }
        }

        return [
            'error' => $lastError,
        ];
    }
}
