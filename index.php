<?php
$lang = (isset($_GET['lang'])) ? trim($_GET['lang']) : $_SERVER['HTTP_ACCEPT_LANGUAGE'];

$webpage = new Homepage($lang);
$webpage->show();

class Homepage {
    protected $lang = "";

    public function __construct($lang = null){
        $this->lang = ($lang != null) ? $this->short_lang($lang) : "en";
    }

    public function show(){
        switch($this->lang){
            case "en" :
                        include_once 'theme/widgets/en/header.php';
                        include_once 'theme/widgets/en/main_carousel.php';
                        include_once 'theme/widgets/en/services.php';
                        include_once 'theme/widgets/en/projects.php';
                        include_once 'theme/widgets/en/footer.php';
            break;
            default:
                        include_once 'theme/widgets/header.php';
                        include_once 'theme/widgets/main_carousel.php';
                        include_once 'theme/widgets/services.php';
                        include_once 'theme/widgets/footer.php';
            break;
        }
    }

    private function short_lang($lang){
        return substr(trim($lang),0,2);
    }
}
?>