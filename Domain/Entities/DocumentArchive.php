<?php

    namespace Domain\Entities;

    use Illuminate\Http\UploadedFile;
    use Illuminate\Support\Facades\Hash;

    class DocumentArchive extends Entity
    {
        protected string $name;
        protected string $description;
        protected string $type;
        protected UploadedFile $uploadedFile;
        public string $filename;

    


        public function __construct(string $name, string $description, string $type, $id = null)
        {
            $this->name        = $name;
            $this->description = $description;
            $this->type        = $type;
            parent::__construct($id);
        }

        //filename generation
        public function getFilename(): string
        {
            return $this->filename;
        }


        public function setUploadFile(UploadedFile $filename): void
        {
            $this->uploadedFile = $filename;
            $this->filename     = $this->generateFilename();
        }

        private function generateFilename(): string
        {
            $ext  = $this->uploadedFile->getClientOriginalExtension();
            $hash = encrypt_filename($this->getName());
            return $hash . "." . $ext;
        }


        public function uploadFile(): void
        {
            $this->uploadedFile->move($this->uploadPath(), $this->getFilename());
        }


        public function uploadPath(): string
        {
            return public_path('archives');
        }

        public function uploadLink(): string
        {
            return "";
        }

        /**
         * @return string
         */
        public function getName(): string
        {
            return $this->name;
        }

        /**
         * @return string
         */
        public function getDescription(): string
        {
            return $this->description;
        }

        /**
         * @return string
         */
        public function getType(): string
        {
            return $this->type;
        }

        /**
         * @return string|null
         */
        public function getTempFilename(): ?string
        {
            return $this->temp_filename;
        }


    }
