<?php

    namespace Domain\ValueObjects;

    class DocFile
    {

        protected string $filename;
        protected string $type;


        /**
         * @param string $filename
         * @param string $type
         */
        public function __construct(string $filename, string $type)
        {
            $this->filename = $filename;
            $this->type     = $type;
        }





    }
