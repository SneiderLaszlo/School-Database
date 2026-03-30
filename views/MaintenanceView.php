<?php
 
class MaintenanceView
{
    public static function home(?string $message = null): void
    {
        $messageHtml = '';
        if ($message)
        {
            $safeMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
            $messageHtml = "<p style='color:pink; font-weight:bold;'>{$safeMessage}</p>";
        }
 
        echo <<<HTML
            <h1>Karbantartás</h1>
            {$messageHtml}
 
            <h2>Adatgenerálás</h2>
            <form method="post" action="index.php?view=maintenance">
                <button type="submit" name="generate-data" onclick="return confirm('Biztosan felülírod az összes adatot?')"> Adatok generálása </button>
            </form>
 
            <hr>
 
            <h2>Adattáblák kezelése</h2>
            <ul>
                <li><a href="index.php?view=subjects">Tantárgyak</a></li>
                <li><a href="index.php?view=classes">Osztályok</a></li>
                <li><a href="index.php?view=students">Tanulók</a></li>
                <li><a href="index.php?view=marks">Osztályzatok</a></li>
            </ul>
        HTML;
    }
}