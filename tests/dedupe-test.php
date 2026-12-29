<?php
require __DIR__ . '/../rtai-dedupe.php';
$e = [];
foreach (['best-ai-tiktok-hashtag-generator-free-2027','best-free-tag-generator-youtube-tiktok-2027','best-free-ai-tag-generator-youtube-2027','clickbait-title-generator-guide','ai-youtube-description-generator','best-youtube-shorts-hashtags-2027'] as $s) $e[] = ['title'=>$s,'slug'=>$s];
$dup = ['Best Free AI TikTok Hashtag Generator in 2027: Grow Your Views','Best AI TikTok Hashtag Generator Free 2027: Dominate the Algorithm','Best AI TikTok Hashtag Generator Free 2027: Skyrocket Your Views','Best Free AI Tag Generator for YouTube Videos in 2027','Best Free Tag Generator for YouTube & TikTok in 2027','TikTok Tags Generator: Get Viral Fast','Best Clickbait Title Generator for YouTube 2027'];
$new = ['How to Read YouTube Audience Retention Graphs','Why Your Reels Stopped Getting Reach','YouTube Tags for Cooking Channels','YouTube Shorts Monetization Requirements 2027','How to Write TikTok Captions That Get Saves'];
$bad = 0;
foreach ($dup as $t) if (rtai_find_duplicate($t,$e)===null) { echo "MISSED: $t\n"; $bad++; }
foreach ($new as $t) if ($c=rtai_find_duplicate($t,$e)) { echo "WRONGLY BLOCKED: $t ($c)\n"; $bad++; }
echo $bad ? "$bad failed\n" : "all passed\n"; exit($bad ? 1 : 0);
