<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Quizze;
use App\Jobs\RecalculateCourseProgress;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class QuizImportService
{
    /**
     * Importer les quiz depuis un fichier JSON.
     *
     * @param UploadedFile $file
     * @param array $data
     * @param string $format
     * @return Course
     */
    public function import(
        UploadedFile $file,
        array $data,
        string $format = 'options'
    ): Course {

        $json = json_decode(file_get_contents($file));

        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($json)) {
            throw ValidationException::withMessages([
                'json_file' => 'Erreur dans le fichier JSON.',
            ]);
        }

        $course = null;

        if (! empty($data['course_id'])) {
            $course = Course::find($data['course_id']);

            if (! $course) {
                throw ValidationException::withMessages([
                    'course_id' => 'Cours introuvable.',
                ]);
            }
        }

        return DB::transaction(function () use ($data, $course, $json, $format) {

            // Création du cours si nécessaire
            $course ??= Course::create([
                'title'      => $data['cours_title'],
                'teacher_id' => 1,
            ]);

            // Création de la leçon
            $lesson = Lesson::create([
                'title'     => $data['lesson_title'],
                'course_id' => $course->id,
            ]);

            $total = count($json);

            foreach ($json as $index => $k) {
                $position = $index + 1;
                if($k->type === 'multiple_choice') {
                $type = $k->type ='single';
            }else{

                $type = $k->type ?? 'single';
            }
                $options = match($type) {
                    'matching' => $k->pairs ?? [],
                    'ordering' => array_values(array_map('strval', (array) ($k->items ?? []))),
                    'typing'   => array_values(array_filter(
                        array_map(fn ($a) => trim((string) $a), (array) ($k->answers ?? [])),
                        fn ($a) => $a !== ''
                    )),
                    default    => $k->options,
                };
            $limits = ['matching' => [2, 8], 'ordering' => [2, 12],'typing' => [1, 10]];
                if (in_array($type, ['matching', 'ordering', 'typing'], true)) {
                    $n = count($options);
                    $min = $limits[$type][0];
                    $max = $limits[$type][1];
                    if ($n < $min || $n > $max) {
                        abort(422, "La question « {$k->question} » doit avoir entre $min et $max éléments.");
                    }
                }

                Quizze::create([
                    'question'      => $k->question,
                    'type'          => $type,
                    'options'       => $options,
                    'lesson_id'     => $lesson->id,
                    'position'      => $position,
                    'points'        => $k->points ?? 6,
                    'next_position' => $position === $total ? 0 : $position + 1,
                    'note'          => '',
                ]);
            }
            // Exécution après validation de la transaction
            RecalculateCourseProgress::dispatch($course->id)->afterCommit();

            return $course;
        });
    }
}
