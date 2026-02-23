<?php

namespace classes\Main;

class LinkGenerator
{

    private string $sTemplateChars = 'AaBbCcDdEeFfGgHhIiJjKkLlMmNnOoPpQqRrSsTtUuVvXxYyZz1234567890_-=+';

    private string $sGeneratedLink = '';

    public function __construct(private int $iLinkLength = 8) {
        $this->generateLink($this->iLinkLength);
        $this->checkExistingLink($this->sGeneratedLink);
    }
    private function getExistingLink(string $sLink = '') {
//        get already generated link from DB
//        connect to DB
//        SELECT $sLink FROM link_table;
//      return result;
        return false; // stub
    }
    private function checkExistingLink($sLink):void {
        $result = $this->getExistingLink($sLink);
//      if $result return 'true' then regenerate link
        if ($result) {
            $this->generateLink($this->iLinkLength);
        }
    }

    private function generateLink($iLinkLength):void {
//        generate short link
        for ($i = 0; $i < $iLinkLength; $i++) {
            $this->sGeneratedLink .= $this->sTemplateChars[rand(0, strlen($this->sTemplateChars)-1)];
        }
    }
    public function getLink():string {
        return $this->sGeneratedLink ?? $this->generateLink($this->iLinkLength);
    }
}