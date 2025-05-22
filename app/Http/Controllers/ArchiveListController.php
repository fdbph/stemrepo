<?php

    namespace App\Http\Controllers;

    use Domain\Repository\IArchiveRepository;

    class ArchiveListController extends Controller
    {

        protected IArchiveRepository $archiveRepository;

        public function __construct(IArchiveRepository $archiveRepository)
        {
            $this->archiveRepository = $archiveRepository;
        }


        public function index()
        {

            $owner_id = request()->input('owner-id');

            $owner = $this->archiveRepository->FindByOwner($owner_id);

            $archives = $this->archiveRepository->GetAllArchiveByOwners($owner_id);

            return view('archive-list.index')->with([
                'archives' => $archives,
                'owner_name' => $owner->completeName(),
                'course'   => $owner->getCourseDescription(),
                'owner_id' => $owner->user_id
            ]);
        }
    }
