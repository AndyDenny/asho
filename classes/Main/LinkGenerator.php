<?php

namespace classes\Main;
class LinkGenerator
{

    private string $sTemplateChars = 'AaBbCcDdEeFfGgHhIiJjKkLlMmNnOoPpQqRrSsTtUuVvXxYyZz1234567890_-=+';

    private string $sGeneratedLink = '';

    public function __construct(private int $iLinkLength = 8) {}

    public function checkExistingShortLink(string $sLink = '') {
        $connection = new ConnectDB();
        $result = $connection->getConnection()->execute_query('SELECT id FROM `links_table` WHERE `link_short_content` = ?', [$sLink]);
        return $result->fetch_array(MYSQLI_ASSOC)["id"];
    }

    public function regenerateLink($sLink): string {
        $result = $this->checkExistingShortLink($sLink);
        if (!empty($result)) {
            $this->generateLink($this->iLinkLength);
        }
        return $this->sGeneratedLink; // I have my doubts
    }
    public function generateLink($iLinkLength): string {
//        generate short link
        $this->sGeneratedLink = "";
        for ($i = 0; $i < $iLinkLength; $i++) {
            $this->sGeneratedLink .= $this->sTemplateChars[rand(0, strlen($this->sTemplateChars)-1)];
        }
        return $this->regenerateLink($this->sGeneratedLink);
    }

    public function getLink():string {
        return $this->sGeneratedLink ?? $this->generateLink($this->iLinkLength);
    }
}