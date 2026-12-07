<?php

namespace App\Services;

class CandidateAiService
{
    public function __construct(protected GeminiService $gemini) {}

    public function generateCoverLetter(array $profile, object $job): array
    {
        $prompt = <<<PROMPT
Viết thư xin việc bằng tiếng Việt, chuyên nghiệp, chân thực và ngắn gọn.

Thông tin ứng viên:
- Họ tên: {$profile['name']}
- Chức danh hiện tại: {$profile['job_title']}
- Thành phố: {$profile['city']}
- Tiểu sử: {$profile['bio']}

Thông tin công việc:
- Chức danh: {$job->title}
- Công ty: {$job->company_name}
- Mô tả: {$job->description}
- Yêu cầu: {$job->requirements}
- Quyền lợi: {$job->benefits}

Trả về JSON hợp lệ, không dùng markdown, đúng cấu trúc:
{
  "cover_letter": "Nội dung thư giới thiệu khoảng 3-5 đoạn",
  "highlights": ["Điểm nổi bật nên nhấn mạnh"]
}
Không bịa đặt kinh nghiệm hoặc bằng cấp không có trong thông tin ứng viên.
PROMPT;

        return $this->decodeJson($prompt);
    }

    public function analyzeCv(string $cvText, object $job): array
    {
        $prompt = <<<PROMPT
Phân tích mức độ phù hợp giữa CV ứng viên và công việc sau.

Công việc: {$job->title}
Mô tả:
{$job->description}
Yêu cầu:
{$job->requirements}

Nội dung CV:
{$cvText}

Trả về JSON hợp lệ, không dùng markdown, đúng cấu trúc:
{
  "match_score": 75,
  "summary": "Tóm tắt đánh giá trong 2 câu",
  "strengths": ["Điểm mạnh phù hợp"],
  "missing_skills": ["Kỹ năng còn thiếu"],
  "improvements": ["Gợi ý cải thiện CV"],
  "interview_questions": ["Câu hỏi phỏng vấn nên chuẩn bị"]
}
Điểm từ 0 đến 100 và chỉ dựa trên thông tin được cung cấp.
PROMPT;

        return $this->decodeJson($prompt);
    }

    public function generateInterviewPrep(object $job): array
    {
        $prompt = <<<PROMPT
Tạo tài liệu ôn phỏng vấn cho ứng viên vào vị trí sau.

Công việc: {$job->title}
Mô tả:
{$job->description}
Yêu cầu:
{$job->requirements}

Trả về JSON hợp lệ, không dùng markdown, đúng cấu trúc:
{
  "questions": ["Câu hỏi phỏng vấn"],
  "answer_tips": ["Gợi ý cách trả lời"],
  "topics_to_review": ["Chủ đề cần ôn"]
}
Ưu tiên câu hỏi liên quan trực tiếp đến công việc và câu hỏi thực tế.
PROMPT;

        return $this->decodeJson($prompt);
    }

    private function decodeJson(string $prompt): array
    {
        $raw = $this->gemini->generateText($prompt, true);
        $raw = preg_replace('/^```(?:json)?\s*/i', '', trim($raw)) ?? trim($raw);
        $raw = preg_replace('/\s*```$/', '', $raw) ?? $raw;
        $data = json_decode($raw, true);

        if (!is_array($data)) {
            throw new \RuntimeException('Gemini trả về dữ liệu không hợp lệ.');
        }

        return $data;
    }
}
