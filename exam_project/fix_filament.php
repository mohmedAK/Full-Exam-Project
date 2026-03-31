<?php
$rules = [
    'department_id' => ['rel' => 'department', 'label' => 'name'],
    'subject_id' => ['rel' => 'subject', 'label' => 'name'],
    'chapter_id' => ['rel' => 'chapter', 'label' => 'name'],
    'exam_template_id' => ['rel' => 'template', 'label' => 'name'],
    'created_by' => ['rel' => 'creator', 'label' => 'name'],
    'generated_by' => ['rel' => 'generator', 'label' => 'name'],
];

// Forms
$forms = glob(__DIR__ . '/app/Filament/Resources/*/Schemas/*Form.php');
foreach ($forms as $form) {
    if (!file_exists($form)) continue;
    $content = file_get_contents($form);
    foreach ($rules as $col => $r) {
        // match TextInput::make('col')->required()->numeric() or similar
        $pattern = "/TextInput::make\('{$col}'\)([\s\S]*?)->numeric\(\)/";
        $replacement = "\\Filament\\Forms\\Components\\Select::make('{$col}')->relationship('{$r['rel']}', '{$r['label']}')$1";
        $content = preg_replace($pattern, $replacement, $content);
        
        // for created_by, numeric() might be there too
        $pattern2 = "/TextInput::make\('{$col}'\)/";
        // if not matched by previous pattern (which removed numeric())
        if (strpos($content, "TextInput::make('{$col}')") !== false) {
             $content = preg_replace($pattern2, "\\Filament\\Forms\\Components\\Select::make('{$col}')->relationship('{$r['rel']}', '{$r['label']}')", $content);
        }
    }
    file_put_contents($form, $content);
}

// Tables
$tables = glob(__DIR__ . '/app/Filament/Resources/*/Tables/*Table.php');
foreach ($tables as $table) {
    if (!file_exists($table)) continue;
    $content = file_get_contents($table);
    foreach ($rules as $col => $r) {
        $pattern = "/TextColumn::make\('{$col}'\)[^;]*?->numeric\(\)/s";
        // TextColumn::make('rel.label')
        $replacement = "TextColumn::make('{$r['rel']}.{$r['label']}')";
        
        // Sometimes it's TextColumn::make('subject_id') -> just replace the inside
        $content = preg_replace("/TextColumn::make\('{$col}'\)/", "TextColumn::make('{$r['rel']}.{$r['label']}')", $content);
        $content = preg_replace("/->numeric\(\)/", "", $content); // lazy strip numeric for relationships in tables
    }
    file_put_contents($table, $content);
}

echo "Done replacing IDs with relationships.";
