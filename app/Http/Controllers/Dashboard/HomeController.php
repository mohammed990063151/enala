<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Pagservice;
use App\Models\CompanyBranch;
use App\Models\Project;
use App\Models\Section;
use App\Models\Faq;
use App\Models\Partner;
use App\Models\GalleryItem;
use App\Models\SectionMedia;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $messagesCount = ContactMessage::count();
        $quoteCount = ContactMessage::where('type', 'quote')->count();
        $servicesCount = Pagservice::count();
        $projectsCount = Project::count();
        $branchesCount = CompanyBranch::count();
        $sectionsCount = Section::count();
        $faqsCount = Faq::count();
        $partnersCount = Partner::count();
        $galleryCount = GalleryItem::count();
        $heroMediaCount = SectionMedia::count();
        $lastMessages = ContactMessage::latest()->take(5)->get();

        return view('admin.dashboard.home', compact(
            'messagesCount',
            'quoteCount',
            'servicesCount',
            'projectsCount',
            'branchesCount',
            'sectionsCount',
            'faqsCount',
            'partnersCount',
            'galleryCount',
            'heroMediaCount',
            'lastMessages'
        ));
    }
}
