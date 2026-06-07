import { Component } from 'vue'


export interface IAssocString
{
    [key: string]: string;
}


export interface IAssocBoolean
{
    [key: string]: boolean;
}


export interface IAssocObject
{
    [key: string]: Record<string, unknown>;
}


export interface IAssocAny
{
    [key: string]: any;
}


export interface IAssocUnknown
{
    [key: string]: unknown;
}


export interface IAssocNumber
{
    [key: string]: number;
}


export interface IAssocAsyncComponent
{
    [key: string]: Component;
}


export interface IAssocType<T>
{
    [key: string]: T;
}
