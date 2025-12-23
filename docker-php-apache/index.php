<?php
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
echo "<h1>Ура! Ты запустил PHP в контейнере Docker! 🎉</h1>";
echo "<p>Этот забавный веб-сайт работает благодаря тебе!</p>";
echo "<p class='emoji'>🐳🚀</p>";
echo "<p>Дата: " . date("d.m.Y") . "</p>";
echo "<p>Версия PHP: " . phpversion() . "</p>";
echo "</body>";
echo "</html>";
?>