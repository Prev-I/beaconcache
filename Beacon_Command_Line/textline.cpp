#include "main.h"
#define COMMANDS  10
void welcome()
{
     cout << "Welcome to Beacon Cache " << VERSION  << "!\r\n\r\n";
}
string capture(string captured)
{
       cin >> captured;
       return captured;       
}
bool check_phrase(string input)
{
     bool condition = false;
     string list[COMMANDS];
     list[0] = "credits";
     list[1] = "run-gwc";
     list[2] = "stop-gwc";
     list[3] = "run-uhc";
     list[4] = "stop-uhc";
     list[5] = "run-ukhl";
     list[6] = "stop-ukhl";
     list[7] = "stop-all";
     list[8] = "name-gwc-networks";
     list[9] = "exit";
     list[10] = "help";
     condition = lookup_command(input, condition, list);
     return condition;
}
void wrap(string line)
{
       cout << "\t" + line + "\r\n";
}
bool lookup_command(string input, bool condition, string list[])
{
     if (input == list[0]) {
        wrap("Copyright 2008 - Beacon Cache UHC + GWC");
        wrap("By: Grant Galitz");
     }
     else if (input == list[1]) 
     {
        
     }
     else if (input == list[2]) 
     {
        
     }
     else if (input == list[3]) 
     {
        
     }
     else if (input == list[4]) 
     {
        
     }
     else if (input == list[5]) 
     {
        
     }
     else if (input == list[6]) 
     {
        
     }
     else if (input == list[7]) 
     {
        
     }
     else if (input == list[8]) 
     {
        
     }
     else if (input == list[9]) 
     {
        condition = true;
     }
     else if (input == list[10]) 
     {
         wrap("All available commands:");
         int i = 0;
         while(i <= COMMANDS) 
         {
                       wrap("\t" + list[i]);
                       i++;
         }
     }
     else
     {
       wrap("ERROR: Undefined command entered");
     }
     return condition;
}
