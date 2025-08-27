<?php

namespace App\Libraries;

use CodeIgniter\Config\Services;

/**
 * Math CAPTCHA Library
 *
 * A math CAPTCHA library for CodeIgniter 4.
 *
 * @package     CodeIgniter
 * @subpackage  Libraries
 * @category    Security
 * @author      Dan Murfitt
 * @link        http://twitter.com/danmurf
 * @license     http://opensource.org/licenses/gpl-license.php GNU Public License (GPLv3)
 */
class Mathcaptcha
{
    private $ci;
    private $language;
    private $operation;
    private $question_format;
    private $question_max_number_size;
    private $answer_format;
    private $question;
    private $answer;

    const MATHCAPTCHA_MAX_QUESTION_NUMBER_SIZE = 10;

    public function __construct()
    {
        $this->ci = Services::language(); 
    }

    public function init(array $config = []): bool
    {
        $this->language = $config['language'] ?? $this->ci->getLocale();
        $this->ci->setLocale($this->language); 

        helper('language'); 
        $this->ci->setLocale($this->language); 

        $this->operation = $this->setOperation($config['operation'] ?? 'addition');
        $this->question_format = $this->setQuestionFormat($config['question_format'] ?? 'word');
        $this->question_max_number_size = $this->setQuestionMaxNumberSize($config['question_max_number_size'] ?? self::MATHCAPTCHA_MAX_QUESTION_NUMBER_SIZE);
        //$this->answer_format = $this->setAnswerFormat($config['answer_format'] ?? 'either');
		$this->answer_format = $this->setAnswerFormat('numeric');
        $this->generateQuestion();

        return true; 
    }

    private function generateQuestion(): void
    {
        $num1 = rand(1, $this->question_max_number_size);
        $num2 = rand(1, $this->question_max_number_size);

        switch ($this->operation) {
            case 'addition':
                $this->question = "What is the sum of $num1 and $num2?";
                $this->answer = $num1 + $num2;
                break;
            case 'subtraction':
                $this->question = "$num1 - $num2";
                $this->answer = $num1 - $num2;
                break;
            case 'multiplication':
                $this->question = "$num1 × $num2";
                $this->answer = $num1 * $num2;
                break;
            case 'division':
                if ($num2 == 0) {
                    $num2 = 1; 
                }
                $this->question = "$num1 ÷ $num2";
                $this->answer = $num1 / $num2;
                break;
            default:
                throw new \Exception("Invalid operation");
        }
		session()->set('captcha_answer', $this->answer);
    }

    private function setOperation($operation): string
    {
        if (is_array($operation)) {
            return $operation[array_rand($operation)];
        }

        return in_array($operation, ['addition', 'subtraction', 'multiplication', 'division']) ? $operation : 'addition';
    }

    private function setQuestionFormat($format): string
    {
        return in_array($format, ['numeric', 'word', 'random']) ? $format : 'word';
    }

    private function setQuestionMaxNumberSize($size): int
    {
        return ($size > 0 && $size <= self::MATHCAPTCHA_MAX_QUESTION_NUMBER_SIZE) ? $size : self::MATHCAPTCHA_MAX_QUESTION_NUMBER_SIZE;
    }

    private function setAnswerFormat($format): string
    {
        return in_array($format, ['numeric', 'word', 'either']) ? $format : 'either';
    }

    public function get_question(): string
    {
        return $this->question;
    }

    public function check_answer($answer): bool
    { 	
		$this->answer_format = 'numeric';
		$correctAnswer = (int) session()->get('captcha_answer');
        switch ($this->answer_format) {
            case 'numeric':
                return is_numeric($answer) && (int)$answer === $correctAnswer;
            case 'word':
                return $answer === $this->convertNumberToWords($correctAnswer);
            case 'either':
                return (is_numeric($answer) && (int)$answer === $correctAnswer) || $answer === $this->convertNumberToWords($correctAnswer);
            default:
                return false;
        }
    }

    private function convertNumberToWords(int $number): string
    {
        $words = [
            0 => 'zero',
            1 => 'one',
            2 => 'two',
            3 => 'three',
            4 => 'four',
            5 => 'five',
            6 => 'six',
            7 => 'seven',
            8 => 'eight',
            9 => 'nine',
            10 => 'ten',
        ];
        return $words[$number] ?? '';
    }
}
