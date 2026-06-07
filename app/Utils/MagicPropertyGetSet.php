<?php
/**
 * Created by Cyberma s.r.o.
 * User: Peter Matisko
 * Date: 6.2.2018
 * Time: 12:27
 */

namespace App\Utils;


trait MagicPropertyGetSet
{

    /**
     * @param string $property
     * @return mixed
     */
    public function __get($property)
    {
        if (property_exists($this, $property)) {
            return $this->$property;
        }
        return null;
    }

    /**
     * @param string $name
     * @param $value
     */
    public function __set($property, $value)
    {
        if (property_exists($this, $property)) {
            $this->$property = $value;
        }
    }
}