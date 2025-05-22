<?php

    namespace Domain\Shared\ValueObject;

    use Illuminate\Http\File;
    use Illuminate\Http\UploadedFile;
    use Illuminate\Support\Str;

    abstract class DocumentFile
    {

        protected string $filename;
        protected string $type;


        public function generateFilename(): string
        {
            $convertSpacing = str_replace(" ", "-", $this->filename);
            $this->filename = time() . "-" . $convertSpacing;
            return $this->filename;
        }

        public function uploadPath(): string
        {
            return public_path('archives');
        }


        public function getLink(): string
        {
            if ($this->filename == "N/A" || $this->filename == null) {
                return "#";
            }
            return asset('/archives/' . $this->filename);
        }

        public function moveUploadedFile(UploadedFile $file): void
        {
            $file->move($this->uploadPath(), $this->generateFilename());
        }

        public function getFileName(): string
        {
            return $this->filename;
        }
        

        public function hasFile(): bool
        {

            return $this->filename != "N/A";
        }


    }
