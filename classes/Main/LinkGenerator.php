<?php

namespace classes\Main;
use classes\Main\ConnectDB;
class LinkGenerator
{

    private string $sTemplateChars = 'AaBbCcDdEeFfGgHhIiJjKkLlMmNnOoPpQqRrSsTtUuVvXxYyZz1234567890_-=+';

    private string $sGeneratedLink = '';

    public function __construct(private int $iLinkLength = 8) {
        $this->generateLink($this->iLinkLength);
        $this->checkExistingLink($this->sGeneratedLink);
    }
    public function getExistingShortLink(string $sLink = '') {
        $connection = new ConnectDB();
        $result = $connection->getConnection()->execute_query('SELECT id FROM `links_table` WHERE `link_short_content` = ?', [$sLink]);
//        get already generated link from DB
//        connect to DB
//        SELECT $sLink FROM link_table;
        $result = $result->fetch_assoc();
        return $result; // stub
    }
    private function checkExistingLink($sLink):void {
//        $result = $this->getExistingShortLink($sLink);
//      if $result return 'true' then regenerate link
        $result = false;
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