<?php

// Query method template:
/*
    public function query_method_name(...) {

        $sql = <<<SQL
            ...
        SQL;

        $params = [...];

        return $this->db_helper->run($sql, $params)->...
    
    }
*/

require path_to('core/DatabaseHelper.php');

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
            GROUP BY m.plan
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
            ORDER BY days.num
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
            ORDER BY play_count DESC, title ASC
        SQL;

        $params = [':month' => $month];

        return $this->db_helper->run($sql, $params)->fetchAll();
    }

    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------

    public function venues_by_province() {

        $sql = <<<SQL
            SELECT id, name, province
            FROM venues
            ORDER BY province, name
        SQL;

        return $this->db_helper->run($sql)->fetchAll();
    }

    public function venue_by_id(int $venue_id) {

        $sql = <<<SQL
            SELECT id, name
            FROM venues
            WHERE id = :venue_id
        SQL;

        $params = [':venue_id' => $venue_id];

        return $this->db_helper->run($sql, $params)->fetchAll();
    }

    public function featured_games_for_venue(int $venue_id) {

        $sql = <<<SQL
            SELECT g.id, g.title
            FROM featured_games fg
            INNER JOIN games g ON g.id = fg.game_id
            WHERE fg.venue_id = :venue_id
            ORDER BY title
        SQL;

        $params = [':venue_id' => $venue_id];

        return $this->db_helper->run($sql, $params)->fetchAll();
    }

    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------

    public function find_game_by_title(string $title) {

        $sql = <<<SQL
            SELECT id, title
            FROM games
            WHERE title = :title
        SQL;

        $params = [':title' => $title];

        return $this->db_helper->run($sql, $params)->fetchAll();
    }

    public function find_game_by_id(int $game_id) {

        $sql = <<<SQL
            SELECT title
            FROM games
            WHERE id = :game_id
        SQL;

        $params = [':game_id' => $game_id];

        return $this->db_helper->run($sql, $params)->fetchAll();
    }

    public function find_featured_game(int $venue_id, int $game_id) {

        $sql = <<<SQL
            SELECT venue_id 
            FROM featured_games
            WHERE venue_id = :venue_id 
            AND game_id = :game_id
        SQL;

        $params = [
            ':venue_id' => $venue_id, 
            ':game_id' => $game_id
        ];

        return $this->db_helper->run($sql, $params)->fetchAll();
    }

    public function add_game(int $venue_id, int $game_id) {

        $sql = <<<SQL
            INSERT INTO featured_games (venue_id, game_id)
            VALUES (:venue_id, :game_id)
        SQL;

        $params = [
            ':venue_id' => $venue_id, 
            ':game_id' => $game_id
        ];

        $this->db_helper->run($sql, $params);
    }

    public function remove_game(int $venue_id, int $game_id) {

        $sql = <<<SQL
            DELETE FROM featured_games
            WHERE venue_id = :venue_id
            AND game_id = :game_id
        SQL;

        $params = [
            ':venue_id' => $venue_id, 
            ':game_id' => $game_id
        ];

        $this->db_helper->run($sql, $params);
    }

    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------

    public function members_filtered_and_sorted(string $plan_filter, string $sorting_direction) {

        $add_filter = $plan_filter === '' ? '' : "WHERE m.plan = :plan_filter";

        $sorting_direction = $sorting_direction === 'asc' ? 'ASC' : 'DESC';

        $sql = <<<SQL
            SELECT m.first_name || ' ' || m.last_name AS "name",
                m.email AS "email",
                m.cell_phone AS "cell",
                m.plan AS "plan",
                m.enrolled_on AS "enrolled_on",
                COUNT(pp.play_id) AS "total_plays"
            FROM members m
            LEFT JOIN play_players pp ON pp.member_id = m.id
            $add_filter
            GROUP BY m.id
            ORDER BY name COLLATE NOCASE $sorting_direction
        SQL;

        $params = $plan_filter === '' ? [] : [':plan_filter' => $plan_filter];

        return $this->db_helper->run($sql, $params)->fetchAll();
    }

    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------

    public function administrator_by_email(string $email) {

        $sql = <<<SQL
            SELECT id, email, digest
            FROM administrators
            WHERE email = :email
        SQL;

        $params = [':email' => $email];

        $rows = $this->db_helper->run($sql, $params)->fetchAll();

        return $rows[0] ?? null;
    }

    public function record_login(int $admin_id, string $now_utc) {

        $sql = <<<SQL
            UPDATE administrators
            SET previous_login = current_login,
                current_login = :now_utc
            WHERE id = :admin_id
        SQL;

        $params = [':now_utc' => $now_utc, ':admin_id' => $admin_id];

        $this->db_helper->run($sql, $params);
    }

    public function previous_login_for_administrator(int $admin_id) {

        $sql = <<<SQL
            SELECT previous_login
            FROM administrators
            WHERE id = :admin_id
        SQL;

        $params = [':admin_id' => $admin_id];

        return $this->db_helper->run($sql, $params)->fetchAll();
    }

    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------

    public function member_by_email(string $member_email) {

        $sql = <<<SQL
            SELECT id
            FROM members
            WHERE LOWER(email) = LOWER(:member_email)
        SQL;

        $params = [':member_email' => $member_email];

        return $this->db_helper->run($sql, $params)->fetch(); // one row or false
    }

    public function member_by_cell(string $member_cell) {

        $sql = <<<SQL
            SELECT id
            FROM members
            WHERE cell_phone = :member_cell
        SQL;

        $params = [':member_cell' => $member_cell];

        return $this->db_helper->run($sql, $params)->fetch(); // one row or false
    }

    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------

    public function member_by_id($member_id) {

        $sql = <<<SQL
            SELECT first_name || ' ' || last_name AS "name", email, cell_phone AS "cell", plan
            FROM members
            WHERE id = :member_id
        SQL;

        $params = [':member_id' => $member_id];

        return $this->db_helper->run($sql, $params)->fetch(); // one row or false
    }

    public function preferred_venues_for_member_by_id($member_id) {

        $sql = <<<SQL
            SELECT v.id, v.name
            FROM preferred_venues pv
            INNER JOIN venues v ON v.id = pv.venue_id
            WHERE pv.member_id = :member_id
            ORDER BY v.name
        SQL;

        $params = [':member_id' => $member_id];

        return $this->db_helper->run($sql, $params)->fetchAll();
    }

    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------

    public function wishlist_games_for_member($member_id) {

        $sql = <<<SQL
            SELECT g.id, g.title, g.play_time_minutes, g.min_players, g.max_players
            FROM wishlist_items wi
            INNER JOIN games g ON g.id = wi.game_id
            WHERE wi.member_id = :member_id
            ORDER BY g.title
        SQL;

        $params = [':member_id' => $member_id];

        return $this->db_helper->run($sql, $params)->fetchAll();
    }

    public function wishlist_featured_venues_for_member($member_id) {

        $sql = <<<SQL
            SELECT wi.game_id, v.id AS "venue_id", v.name AS "venue_name"
            FROM wishlist_items wi
            INNER JOIN featured_games fg ON fg.game_id = wi.game_id
            INNER JOIN preferred_venues pv ON pv.venue_id = fg.venue_id
            AND pv.member_id = wi.member_id
            INNER JOIN venues v ON v.id = fg.venue_id
            WHERE wi.member_id = :member_id
            ORDER BY v.name
        SQL;

        $params = [':member_id' => $member_id];

        return $this->db_helper->run($sql, $params)->fetchAll();
    }

    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------

    public function ten_games_by_title($search) {

        $sql = <<<SQL
            SELECT id, title
            FROM games
            WHERE LOWER(title) LIKE LOWER(:search)
            ORDER BY title
            LIMIT 10;
        SQL;

        $params = [':search' => "{$search}%"];

        return $this->db_helper->run($sql, $params)->fetchAll();
    }

    public function remove_from_wishlist($game_id, $member_id) {

        $sql = <<<SQL
            DELETE FROM wishlist_items
            WHERE member_id = :member_id
            AND game_id = :game_id
        SQL;

        $params = [':member_id' => $member_id, ':game_id' => $game_id];

        return $this->db_helper->run($sql, $params)->rowCount();
    }

    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------

    public function game_information_by_id($game_id) {

        $sql = <<<SQL
            SELECT id, title, play_time_minutes, min_players, max_players
            FROM games
            WHERE id = :game_id
        SQL;

        $params = [':game_id' => $game_id];

        return $this->db_helper->run($sql, $params)->fetch();
    }

    public function is_game_already_on_wishlist($game_id, $member_id) {

        $sql = <<<SQL
            SELECT member_id, game_id
            FROM wishlist_items
            WHERE member_id = :member_id
            AND game_id = :game_id
        SQL;

        $params = [':game_id' => $game_id, ':member_id' => $member_id];

        return $this->db_helper->run($sql, $params)->fetch();
    }

    public function add_to_wishlist($game_id, $member_id) {

        $sql = <<<SQL
            INSERT INTO wishlist_items (member_id, game_id)
            VALUES (:member_id, :game_id)
        SQL;

        $params = [':game_id' => $game_id, ':member_id' => $member_id];

        $this->db_helper->run($sql, $params);
    }

    public function featured_preferred_venues_for_game($game_id, $member_id) {

        $sql = <<<SQL
            SELECT v.id, v.name
            FROM featured_games fg
            INNER JOIN preferred_venues pv ON pv.venue_id = fg.venue_id
            AND pv.member_id = :member_id
            INNER JOIN venues v ON v.id = fg.venue_id
            WHERE fg.game_id = :game_id
            ORDER BY v.name
        SQL;

        $params = [':game_id' => $game_id, ':member_id' => $member_id];

        return $this->db_helper->run($sql, $params)->fetchAll();
    }


    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------

    public function connection_count_for_member($member_id) {

        $sql = <<<SQL
            SELECT COUNT(*) AS "total"
            FROM connections
            WHERE member_id = :member_id
        SQL;

        $params = [':member_id' => $member_id];

        return $this->db_helper->run($sql, $params)->fetch()['total'];

    }

    public function connections_wanting_game($game_id, $member_id) {

        $sql = <<<SQL
            SELECT m.id, m.first_name || ' ' || m.last_name AS "name", m.email,
                m.cell_phone AS "cell", m.preferred_contact_method
            FROM connections c
            INNER JOIN members m ON m.id = c.connected_member_id
            INNER JOIN wishlist_items wi ON wi.member_id = m.id
            WHERE c.member_id = :member_id
            AND wi.game_id = :game_id
            ORDER BY m.first_name, m.last_name
        SQL;

        $params = [':game_id' => $game_id, ':member_id' => $member_id];

        return $this->db_helper->run($sql, $params)->fetchAll();
    }

    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------

    public function add_play($game_id, $venue_id, $played_on, $players) {

        $this->db_helper->run('BEGIN');

        try {

            $sql = <<<SQL
                INSERT INTO plays (game_id, venue_id, played_on)
                VALUES (:game_id, :venue_id, :played_on)
            SQL;

            $this->db_helper->run($sql, [
                ':game_id' => $game_id,
                ':venue_id' => $venue_id,
                ':played_on' => $played_on,
            ]);

            $id = $this->db_helper
                ->run('SELECT last_insert_rowId() AS id')
                ->fetch()['id'];

            $sql = <<<SQL
                INSERT INTO play_players (play_id, member_id, score)
                VALUES (:play_id, :member_id, :score)
            SQL;

            foreach($players as $player) {
                $this->db_helper->run($sql, [
                    ':play_id' => $id,
                    ':member_id' => $player['member_id'],
                    ':score' => $player['score'],
                ]);
            }
                
            $this->db_helper->run('COMMIT');

        } catch(Exception $e) {
            $this->db_helper->run('ROLLBACK');
            throw $e;
        }

        return $id;
    }

    public function members_are_connected($member_id, $other_member_id) {

        $sql = <<<SQL
            SELECT member_id
            FROM connections
            WHERE member_id = :member_id
            AND connected_member_id = :other_member_id
        SQL;

        $params = [':member_id' => $member_id, ':other_member_id' => $other_member_id];

        return $this->db_helper->run($sql, $params)->fetch();
    }

    public function member_connections($member_id) {

        $sql = <<<SQL
            SELECT m.id, m.first_name || ' ' || m.last_name AS "name"
            FROM connections c
            INNER JOIN members m ON m.id = c.connected_member_id
            WHERE c.member_id = :member_id
            ORDER BY name
        SQL;

        $params = [':member_id' => $member_id];

        return $this->db_helper->run($sql, $params)->fetchAll();
    }


}
