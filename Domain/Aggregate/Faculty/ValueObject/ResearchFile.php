<?php

	namespace Domain\Aggregate\Faculty\ValueObject;

	use Domain\Shared\ValueObject\DocumentFile;

    class ResearchFile extends DocumentFile
	{
        protected string $filename;
        protected string $type;

        public function __construct(string $filename, string $type)
        {
            $this->filename = $filename;
            $this->type     = $type;
        }

        public function hasFile() : bool
        {
            $path = public_path("archives/" . $this->filename);
            return  $this->filename && file_exists($path);
        }

    }
