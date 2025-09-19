<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CourseController extends Controller
{
    //
    //courses show
    public function course()
    {
        $courses = config('course'); // Load all courses
        $apiKey = config('services.youtube.api_key'); // Make sure to add your API key here

        // Loop through each course to fetch additional data from the YouTube API
        foreach ($courses as $slug => &$course) {
            $response = Http::get('https://www.googleapis.com/youtube/v3/playlists', [
                'part' => 'snippet,contentDetails',
                'id' => $course['playlist_id'],
                'key' => $apiKey,
            ]);

            $data = $response->json();

            // Check if the API call was successful and data exists
            if (isset($data['items'][0])) {
                $playlist = $data['items'][0];

                // Get the thumbnail image URL
                $course['image'] = $playlist['snippet']['thumbnails']['high']['url'] ?? asset('img/default.png');

                // Get the total number of videos in the playlist
                $course['video_count'] = $playlist['contentDetails']['itemCount'] ?? 0;
            } else {
                // Set default values if API call fails
                $course['image'] = asset('img/default.png');
                $course['video_count'] = 0;
            }
        }

        // dd($courses);
        return view('blog.courses', compact('courses'));

    }

    //show each course
    public function show($slug)
    {
        $courses = config('course');

        if (!isset($courses[$slug])) {
            abort(404);
        }

        $course = $courses[$slug];
        $apiKey = env('YOUTUBE_API_KEY');
        $playlistId = $course['playlist_id'];

        $url = "https://www.googleapis.com/youtube/v3/playlistItems?part=snippet&playlistId={$playlistId}&maxResults=20&key={$apiKey}";
        $response = Http::get($url);

        $videos = $response->json()['items'] ?? [];

        return view('blog.course-show', compact('course', 'videos'));
    }

    //learning path
    public function learningPath()
    {
        return view('learning-path');
    }
}
