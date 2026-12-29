<?php
/**
 * Duplicate-topic guard. A topic is rejected when its core words match a post
 * that is already on the blog, ignoring filler such as "best", "free", "2027".
 */
function rtai_tokens($text) {
    static $stop = null, $same = null;
    if ($stop === null) {
        $stop = array_flip(explode(' ', 'a an and are as at be by can do does for from get how i in into is it its my of on or our should that the this to top up use using vs we what when which why will with you your best free ai online tool guide complete ultimate easy fast grow boost skyrocket dominate algorithm view reach viral more tip'));
        $same = ['hashtag' => 'tag', 'yt' => 'youtube', 'ig' => 'instagram', 'generate' => 'generator', 'generating' => 'generator'];
    }
    $text = strtolower(html_entity_decode((string)$text, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    $out = [];
    foreach (preg_split('/[^a-z0-9]+/', $text, -1, PREG_SPLIT_NO_EMPTY) as $w) {
        if (ctype_digit($w)) continue;                       // years, "-21" slug suffixes, list counts
        if (strlen($w) > 3 && substr($w, -1) === 's' && substr($w, -2) !== 'ss') $w = substr($w, 0, -1);
        $w = $same[$w] ?? $w;
        if (!isset($stop[$w])) $out[$w] = true;
    }
    return array_keys($out);
}

/** Returns the title of the clashing post, or null when the topic is new. */
function rtai_find_duplicate($title, array $existing) {
    $a = rtai_tokens($title);
    if (!$a) return '(no distinctive words)';
    foreach ($existing as $post) {
        foreach ([$post['title'], $post['slug']] as $text) {
            $b = rtai_tokens($text);
            if (!$b) continue;
            $common = count(array_intersect($a, $b));
            $union  = count(array_unique(array_merge($a, $b)));
            if ($common / $union >= 0.6) return $post['title'];
        }
    }
    return null;
}

/** Every published post as [title, slug], or false if the list is incomplete. */
function rtai_existing_posts() {
    $all = [];
    for ($page = 1; $page <= 50; $page++) {
        $ch = curl_init(WP_URL . "/wp-json/wp/v2/posts?per_page=100&page={$page}&_fields=title,slug");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 60,
            CURLOPT_USERAGENT      => 'RapidTagsAI-Blogger/1.0 (+https://rapidtagsai.com)',
        ]);
        $body = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $rows = json_decode((string)$body, true);
        if ($code === 400 && $page > 1 && ($rows['code'] ?? '') === 'rest_post_invalid_page_number') return $all;
        if ($code !== 200 || !is_array($rows)) {
            log_msg("Could not read existing posts (page $page, HTTP $code)");
            return false;
        }
        foreach ($rows as $r) {
            $all[] = [
                'title' => html_entity_decode($r['title']['rendered'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                'slug'  => $r['slug'] ?? '',
            ];
        }
        if (count($rows) < 100) return $all;
    }
    return $all;
}
