<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';

    protected $fillable = ['judul', 'isi', 'gambar', 'video_url'];

    public function getYoutubeIdAttribute(): ?string
{
    if (! $this->video_url) {
        return null;
    }

    if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $this->video_url, $m)) {
        return $m[1];
    }

    return null;
    }

    public function getEmbedUrlAttribute(): ?string
    {
        return $this->youtube_id
            ? 'https://www.youtube.com/embed/'.$this->youtube_id
            : null;
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->youtube_id
            ? 'https://i.ytimg.com/vi/'.$this->youtube_id.'/hqdefault.jpg'
            : null;
    }

    public function getIsFileVideoAttribute(): bool
    {
        return (bool) ($this->video_url && preg_match('~\.(mp4|webm|ogg)(\?.*)?$~i', $this->video_url));
    }
}

