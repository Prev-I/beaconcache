#include "main.h"
void welcome()
{
     cout << "Welcome to Beacon Cache " << VERSION  << "!\r\n\r\n";
     wrap("Type help for command-line information.\r\n\r\n\r\n");
}
string capture(string captured)
{
       cin >> captured;
       return captured;       
}
bool check_phrase(string input)
{
     bool condition = false;
     condition = lookup_command(input, condition);
     return condition;
}
void wrap(string line)
{
       cout << "\t" + line + "\r\n";
}
bool lookup_command(string input, bool condition)
{
     if (input == "credits") {
        wrap("Copyright 2008 - Beacon Cache UHC + GWC");
        wrap("By: Grant Galitz");
     }
     else if (input == "exit" || input == "quit") 
     {
        condition = true;
     }
     else if (input == "help") 
     {
         wrap("All available commands:");
         wrap("\tsetup");
         wrap("\trun");
         wrap("\tcredits");
         wrap("\texit / quit");
     }
     else
     {
       wrap("ERROR: Undefined command entered");
     }
     return condition;
}
