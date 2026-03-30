<?php

class LayoutView
{
    public static function head(string $title = "Iskolai nyilvántartó rendszer"): void
    {
        echo <<<HTML
        <!DOCTYPE html>
        <html lang="hu">
        <head>
            <meta charset="UTF-8">
            <title>{$title}</title>
        </head>
        <body>
        HTML;
    }

    public static function menu(): void
    {
        echo <<<HTML
        <nav>
            <a href="index.php?view=home" style="color:white; background:blue; padding:5px 10px; border-radius:8px; text-decoration:none; margin-bottom: 15px;">Kezdőlap</a> 
            <!-- <a href="index.php?view=subjects"style="color:white; background:#3498db; padding:5px 10px; border-radius:8px; text-decoration:none; margin-bottom: 15px;">Tantárgyak</a> 
            <a href="index.php?view=classes"style="color:white; background:#3498db; padding:5px 10px; border-radius:8px; text-decoration:none; margin-bottom: 15px;">Osztályok</a> 
            <a href="index.php?view=students"style="color:white; background:#3498db; padding:5px 10px; border-radius:8px; text-decoration:none; margin-bottom: 15px;">Tanulók</a> 
            <a href="index.php?view=marks"style="color:white; background:#3498db; padding:5px 10px; border-radius:8px; text-decoration:none; margin-bottom: 15px;">Osztályzatok</a>  -->
            <a href="index.php?view=lists"style="color:white; background:#3498db; padding:5px 10px; border-radius:8px; text-decoration:none; margin-bottom: 15px;">Listák</a> 
            <a href="index.php?view=maintenance"style="color:white; background:#3498db; padding:5px 10px; border-radius:8px; text-decoration:none; margin-bottom: 15px;">Karbantartás</a> 
            
        </nav>
        <hr>
        HTML;
    }

    public static function footer(): void
    {
        echo <<<HTML
        <hr>
        <footer>
            <p>Sneider László: Teljes Verzió &copy; 2026</p>
        </footer>
        </body>
        </html>
        HTML;
    }
}
