<?php
$containerId = trim(file_get_contents('/etc/hostname'));
echo "<!DOCTYPE html>";
echo "<html>";
echo "<head>";
echo "<title>Поздравляем!</title>";
echo "<style>";
echo "body { font-family: Arial, sans-serif; text-align: center; padding: 50px; background-color: #e0f7fa; }";
echo "h1 { color: #007bff; }";
echo ".emoji { font-size: 50px; }";
echo "</style>";
echo "</head>";
echo "<body>";
echo "<h1>Ура! Ты запустил PHP с Docker Compose! 🎉</h1>";
echo "<p>Этот забавный веб-сайт работает благодаря тебе!</p>";
echo "<p>PHP работает в контейнере с ID: <strong>$containerId</strong></p>";
echo "<p class='emoji'>🐳🚀</p>";
echo "<p>Дата: " . date("d.m.Y") . "</p>";
echo "<p>Версия PHP: " . phpversion() . "</p>";
echo "</body>";
echo "</html>";
?>