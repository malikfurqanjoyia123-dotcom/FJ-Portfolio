<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FJAIController extends Controller
{
    public function chat(Request $request)
    {
        $message = strtolower(trim($request->input('message')));


        if (
            $message == 'hi' ||
            $message == 'hello' ||
            $message == 'hey'
        )
        {
            $reply = "Hello 👋 I'm FJ AI. Ask me about Furqan's skills, projects, experience, CV or contact details.";
        }


        elseif (
            str_contains($message, 'why hire') ||
            str_contains($message, 'why should i hire') ||
            str_contains($message, 'hire you') ||
            str_contains($message, 'hire furqan')
        )
        {
            $reply = "You should hire FK Furqan Joyia because he creates modern responsive websites, develops Laravel applications, builds clean user interfaces and focuses on delivering professional web solutions.";
        }


        elseif (
            str_contains($message, 'who are you') ||
            str_contains($message, 'about furqan') ||
            $message == 'furqan'
        )
        {
            $reply = "FK Furqan Joyia is a passionate Web Developer specializing in HTML, CSS, Bootstrap, JavaScript, Laravel, PHP and MySQL.";
        }


        elseif (
            str_contains($message, 'skill') ||
            str_contains($message, 'skills')
        )
        {
            $reply = "Furqan's skills include HTML5, CSS3, Bootstrap, JavaScript, PHP, Laravel and MySQL. He creates responsive and user-friendly web applications.";
        }


        elseif (
            str_contains($message, 'project') ||
            str_contains($message, 'projects')
        )
        {
            $reply = "Current projects include the Personal Portfolio Website and Joyia AI, which is an AI assistant project under development.";
        }


        elseif (
            str_contains($message, 'experience')
        )
        {
            $reply = "Furqan has experience in Frontend Development, Laravel Projects and Graphic Designing. He is continuously improving his development skills.";
        }


        elseif (
            str_contains($message, 'service') ||
            str_contains($message, 'services')
        )
        {
            $reply = "Furqan provides Web Development services including responsive websites, Laravel applications, frontend design and database solutions.";
        }


        elseif (
            str_contains($message, 'technology') ||
            str_contains($message, 'technologies')
        )
        {
            $reply = "Technologies used by Furqan include HTML, CSS, Bootstrap, JavaScript, PHP, Laravel and MySQL.";
        }


        elseif (
            str_contains($message, 'joyia ai')
        )
        {
            $reply = "Joyia AI is an AI assistant project built with Laravel. It is designed to provide smart conversations and information.";
        }


        elseif (
            str_contains($message, 'cv') ||
            str_contains($message, 'resume')
        )
        {
            $reply = "You can download Furqan's CV from the Download CV button available on the portfolio.";
        }


        elseif (
            str_contains($message, 'contact') ||
            str_contains($message, 'email')
        )
        {
            $reply = "You can contact FK Furqan Joyia through the Contact section of this portfolio website.";
        }


        elseif (
            str_contains($message, 'location') ||
            str_contains($message, 'where')
        )
        {
            $reply = "FK Furqan Joyia is based in Pakistan.";
        }


        elseif (
            str_contains($message, 'freelance')
        )
        {
            $reply = "Yes, Furqan is available for freelance website development and web projects.";
        }


        else
        {
            $reply = "🤖 Sorry, I couldn't understand that. Try asking about Skills, Projects, Experience, CV, Contact or Hiring.";
        }


        return response()->json([
            'reply' => $reply
        ]);
    }
}