<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function showFaq()
    {
        
        $faqs = collect([
            [
                'title' => 'What is the objective of the company?',
                'message' => 'Our objective is to organize information about the value and market of Green Cardamom produced in India and make it accessible to everyone.',
            ],
            [
                'title' => 'What is profile mapping?',
                'message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Placeat laborum modi, at ad quod doloribus perferendis nulla dolorem ipsam esse.',
            ],
            [
                'title' => 'What are the informations that we get from profile mapping?',
                'message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quo consequuntur quos velit modi in? Adipisci eveniet explicabo molestiae laboriosam veritatis?',
            ],
            [
                'title' => 'How to buy and sell?',
                'message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Vero nam nostrum dignissimos totam consequatur voluptas sunt quae laudantium ullam consectetur.',
            ],
            [
                'title' => 'How to use the App?',
                'video' => 'https://www.youtube.com/embed/y-KicubgMLE?autoplay=1&mute=1', // Video is optional
            ],
            [
                'title' => 'How to read and understand data in mobile application?',
                'message' => 'Connecting farmers and traders through workshops, webinars, and events.',
            ],
            [
                'title' => 'What are Cardamom Auction.com Services?',
                'message' => 'Conducting in-depth research to uncover the potential of the Green Cardamom market.',
            ],
            [
                'title' => 'What are Cardamom Auction.com Unique Features?',
                'message' => 'Leveraging modern technology to provide real-time insights and updates.',
            ],
            [
                'title' => 'What about Cardamom Auction.com Team?',
                'message' => 'Collaborating with agricultural experts and trade bodies for mutual growth.',
            ],
            [
                'title' => 'What are the documents needed to be a buyer in Cardamom Auction.com?',
                'message' => 'Expanding to global markets while ensuring value for Indian farmers.',
            ],
            [
                'title' => 'What are the cardamom qualities available in wholesale and retail manner?',
                'message' => 'We value your feedback to improve our services continually.',
            ],
        ]);

        return view('faq', compact('faqs')); 
    }
}
