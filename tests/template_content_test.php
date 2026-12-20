<?php
/**
 * Run with: php tests/template_content_test.php
 */
require __DIR__ . '/../zc_plugins/OrderCommentTemplates/v1.0.2/admin/includes/classes/TemplateContent.php';

use Zencart\Plugins\Admin\OrderCommentTemplates\TemplateContent;

$html = [
    "one\ntwo\r\n\r\nthree" => '<p>one<br>two</p><p>three</p>',
    'Tom & co: 5 < 6 <me@example.com>' => '<p>Tom &amp; co: 5 &lt; 6 &lt;me@example.com&gt;</p>',
    "<b>Hi</b>\nthere" => '<b>Hi</b><br>there',
    "<p>one</p>\n<p>two</p>" => "<p>one</p>\n<p>two</p>",
];
$blank = ['' => true, " \n" => true, '<p>&nbsp;</p>' => true, '<p><br></p>' => true, '0' => false, '<p>a</p>' => false, '<img src="a.png">' => false];

$failures = 0;
$check = static function (string $input, mixed $expected, mixed $actual) use (&$failures): void {
    if ($expected !== $actual) {
        $failures++;
        echo 'FAILED for ' . var_export($input, true) . ': expected ' . var_export($expected, true) . ', got ' . var_export($actual, true) . "\n";
    }
};
foreach ($html as $input => $expected) {
    $check((string)$input, $expected, TemplateContent::toHtml((string)$input));
    $check((string)$input, (string)$input, TemplateContent::forEditor((string)$input, false));
}
foreach ($blank as $input => $expected) {
    $check((string)$input, $expected, TemplateContent::isBlank((string)$input));
}

echo $failures === 0 ? "All tests passed.\n" : "{$failures} failed.\n";
exit($failures === 0 ? 0 : 1);
