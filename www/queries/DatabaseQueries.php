<?php

require path_to('core/DatabaseHelper.php');

// Where your database queries live. Add a method per question you want to
// ask the database, and call it from a controller:
//
//     public function all_albums()
//     {
//         return $this->db_helper
//             ->run("SELECT * FROM albums ORDER BY released")
//             ->fetchAll();
//     }
//
// Values always go in as parameters, never glued into the SQL string:
//
//     public function albums_by_artist($artist_id)
//     {
//         return $this->db_helper
//             ->run("SELECT * FROM albums WHERE artist_id = ?", [$artist_id])
//             ->fetchAll();
//     }
class DatabaseQueries
{
    private $db_helper;

    public function __construct()
    {
        $config = require path_to('config/database.php');
        $this->db_helper = new DatabaseHelper($config);
    }

    public function plays_this_month_vs_last_month(string $this_month, string $last_month) {

        $sql = <<<SQL
            SELECT
                (SELECT COUNT(*) FROM plays WHERE strftime('%Y-%m', played_on) = 
                :this_month) AS "this_month",
                (SELECT COUNT(*) FROM plays WHERE strftime('%Y-%m', played_on) = 
                :last_month) AS "last_month"
        SQL;

        $params = [':this_month' => $this_month, ':last_month' => $last_month];

        return $this->db_helper->run($sql, $params)->fetchAll();
    }

    public function avg_plays_per_plan(string $month) {

        $sql = <<<SQL
            SELECT m.plan, ROUND(COUNT(p.id) * 1.0 / COUNT(DISTINCT m.id), 1) AS "avg_plays"
            FROM members m
            LEFT JOIN play_players pp ON pp.member_id = m.id
            LEFT JOIN plays p ON p.id = pp.play_id
            AND strftime('%Y-%m', p.played_on) = :month
            GROUP BY m.plan;
        SQL;

        $params = [':month' => $month];

        return $this->db_helper->run($sql, $params)->fetchAll();
    }

    public function plays_by_weekday() {

        $sql = <<<SQL
            WITH days (num, dayName) AS (
                VALUES 	('0','Sunday'),
                        ('1','Monday'),
                        ('2','Tuesday'),
                        ('3','Wednesday'),
                        ('4','Thursday'),
                        ('5','Friday'),
                        ('6','Saturday') 
            )
            SELECT days.dayName AS "day", COUNT(plays.id) AS "play_count"
            FROM days
            LEFT JOIN plays ON strftime('%w', plays.played_on) = days.num
            GROUP BY days.num
            ORDER BY days.num;
        SQL;

        return $this->db_helper->run($sql)->fetchAll();
    }

    public function top_games_this_month(string $month) {

        $sql = <<<SQL
            WITH monthly AS (
                SELECT g.id, g.title, COUNT(*) AS "play_count"
                FROM plays p
                JOIN games g ON g.id = p.game_id
                WHERE strftime('%Y-%m', p.played_on) = :month
                GROUP BY g.id, g.title
            )
            SELECT title, play_count
            FROM monthly
            WHERE play_count >= COALESCE(
            (SELECT play_count FROM monthly ORDER BY play_count DESC LIMIT 1 OFFSET 4), 0)
            ORDER BY play_count DESC, title ASC;
        SQL;

        $params = [':month' => $month];

        return $this->db_helper->run($sql, $params)->fetchAll();
    }

}
