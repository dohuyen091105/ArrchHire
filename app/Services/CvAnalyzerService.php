<?php

namespace App\Services;

use Smalot\PdfParser\Parser;
use Illuminate\Support\Facades\Storage;

class CvAnalyzerService
{
    public function __construct(protected GeminiService $gemini) {}

    public function analyzeMatch(string $cvRelativePath, string $jobTitle, string $jobRequirements): array
    {
        // 1. Lấy đường dẫn thực tế trong storage/app/private/
        $fullPath = Storage::disk('local')->path($cvRelativePath);

        // 2. Trích xuất văn bản từ PDF
        $parser = new Parser();
        $pdf = $parser->parseFile($fullPath);
        $cvText = mb_substr($pdf->getText(), 0, 12000); // Giới hạn độ dài để tối ưu token

        // 3. Gửi sang Gemini để chấm điểm
        $prompt = <<<PROMPT
Đánh giá mức độ phù hợp giữa CV ứng viên và yêu cầu công việc dưới đây.

Vị trí tuyển dụng: {$jobTitle}
Yêu cầu công việc:
{$jobRequirements}

Nội dung CV ứng viên:
{$cvText}

Hãy trả về JSON chính xác theo cấu trúc:
{
  "match_score": 85,
  "summary": "Tóm tắt ngắn gọn 2 câu về ứng viên",
  "strengths": ["Điểm mạnh 1", "Điểm mạnh 2"],
  "missing_skills": ["Kỹ năng còn thiếu 1", "Kỹ năng còn thiếu 2"],
  "interview_questions": ["Câu hỏi phỏng vấn gợi ý 1", "Câu hỏi phỏng vấn gợi ý 2"]
}
PROMPT;

        $rawJson = $this->gemini->generateText($prompt, true);
        return json_decode($rawJson, true) ?? [];
    }
}