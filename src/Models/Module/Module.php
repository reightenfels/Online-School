<?php
/**
 * Класс модуля курса
 */
namespace app\src\Models\Module;

trait ModuleTrait {
    private ?int $ID = NULL;
    private ?string $title = NULL;
    private ?string $desc = NULL;
    private ?string $unlockType = NULL;
    private ?int $daysToOpen = NULL;
    private ?array $videoData = NULL;
    private ?array $files = NULL;

    public function getID (): ?int {
        return $this->ID ? $this->ID : NULL;
    }

    public function getTitle (): ?string {
        return $this->title ? $this->title : NULL;
    }

    public function getDesc (): ?string {
        return $this->desc ? $this->desc : NULL;
    }

    public function getUnlockType (): ?string {
        return $this->unlockType ? $this->unlockType : NULL;
    }

    public function getDaysToOpen (): ?int {
        return $this->daysToOpen;
    }

    public function getVideoUrl (): ?string {
        if (!isset($this->videoData)) {
            return NULL;
        }

        return $this->videoData['ssylka'] ?? '';
    }

    public function getVideoPreviewUrl (): ?string {
        if (!isset($this->videoData)) {
            return NULL;
        }

        return $this->videoData['prevyu'] ?? '';
    }

    public function getVideoTitle (): ?string {
        if (!isset($this->videoData)) {
            return NULL;
        }

        return $this->videoData['zagolovok'] ?? '';
    }

    public function getFiles (): ?array {
        return $this->files;
    }

    public function getVideoData (): ?array {
        return $this->videoData;
    }
}

class Module {
    use ModuleTrait;

    function __construct (ModuleBuilder $builder) {
        $this->ID = $builder->getID();
        $this->title = $builder->getTitle();
        $this->desc = $builder->getDesc();
        $this->unlockType = $builder->getUnlockType();
        $this->daysToOpen = $builder->getDaysToOpen();
        $this->videoData = $builder->getVideoData();
        $this->files = $builder->getFiles();
    }

    public static function builder (): ModuleBuilder {
        return new ModuleBuilder();
    }
}

class ModuleBuilder {
    use ModuleTrait;

    public function setID (?int $ID): self {
        $this->ID = $ID;
        return $this;
    }

    public function setTitle (?string $title): self {
        $this->title = $title;
        return $this;
    }

    public function setDesc (?string $desc): self {
        $this->desc = $desc;
        return $this;
    }

    public function setUnlockType (?string $unlockType): self {
        $this->unlockType = $unlockType;
        return $this;
    }

    public function setDaysToOpen (?int $daysToOpen): self {
        $this->daysToOpen = $daysToOpen;
        return $this;
    }

    public function setVideoData (?array $videoData): self {
        $this->videoData = $videoData;
        return $this;
    }

    public function setFiles (?array $files): self {
        $this->files = $files;
        return $this;
    }

    public function build (): Module {
        return new Module($this);
    }
}
?>