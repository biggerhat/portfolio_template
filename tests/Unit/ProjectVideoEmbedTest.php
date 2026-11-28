<?php

namespace Tests\Unit;

use App\Models\Project;
use PHPUnit\Framework\TestCase;

class ProjectVideoEmbedTest extends TestCase
{
    public function test_youtube_and_vimeo_links_become_embed_urls(): void
    {
        $project = new Project(['videos' => "https://youtu.be/dQw4w9WgXcQ\nhttps://www.youtube.com/watch?v=dQw4w9WgXcQ\nhttps://vimeo.com/123456"]);

        $this->assertSame([
            'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ',
            'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ',
            'https://player.vimeo.com/video/123456',
        ], $project->video_embeds);
    }

    public function test_other_hosts_are_ignored(): void
    {
        $project = new Project(['videos' => "https://evil.example/embed/x\njavascript:alert(1)"]);

        $this->assertSame([], $project->video_embeds);
    }
}
