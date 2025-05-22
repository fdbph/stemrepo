<?php

	namespace Domain\Aggregate\AcademicDepartment\ValueObject;

	use Domain\Shared\ValueObject\DocumentFile;

    class Prospectus extends DocumentFile
	{
        public function __construct(string $filename, string $type)
        {
            $this->filename = $filename;
            $this->type = $type;
        }



	}
