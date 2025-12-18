<?php

namespace App\Entity;

use App\Repository\OrderRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: OrderRepository::class)]
#[ORM\Table(name: 'restaurant_order')]
class Order
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'orders')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotBlank(message: "Выберите клиента")]
    private ?Client $client = null;

    #[ORM\ManyToMany(targetEntity: Dish::class)]
    #[Assert\Count(min: 1, minMessage: "Заказ должен содержать хотя бы одно блюдо")]
    private Collection $dishes;

    public function __construct()
    {
        $this->dishes = new ArrayCollection();
    }

    public function getTotal(): float
    {
        $total = 0;
        foreach ($this->dishes as $dish) {
            $total += $dish->getPrice();
        }
        return $total;
    }

    public function getId(): ?int 
    { 
        return $this->id; 
    }
    public function getClient(): ?Client 
    { 
        return $this->client; 
    }
    public function setClient(?Client $client): self 
    { 
        $this->client = $client; 
        return $this; 
    }
    public function getDishes(): Collection 
    { 
        return $this->dishes; 
    }


    public function addDish(Dish $dish): self
    {
        if (!$this->dishes->contains($dish)) {
            $this->dishes->add($dish);
        }
        return $this;
    }


    public function removeDish(Dish $dish): self
    {
        $this->dishes->removeElement($dish);
        return $this;
    }
}