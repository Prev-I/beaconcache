#include "menu.h"

void Menu::Welcome(Menu *sub)
{
     wrap_exact("Welcome to Beacon Cache "VERSION"!", 0, 2);
     wrap_exact("Type help for command-line information.", 0, 3);
     if (sub->level != home)
     {
          ErrorQuit(sub);
     }
     else
     {
         MainSwitchPanel(sub);
     }
}
void Menu::wrap_exact(string line, int tabs, int newline)
{
     string tab_it, new_it;
     for (int start = 0; start < tabs; start++)
     {
         tab_it += "\t";
     }
     for (int start2 = 0; start2 < newline; start2++)
     {
         new_it += "\r\n";
     }
     cout << tab_it + line + new_it;
}
void Menu::MainSwitchPanel(Menu *sub)
{
     if (sub->level == home)
     {
          wrap_exact("Main Menu:", 1, 1);
          MainMenuPanel(sub);
     }
     else if (sub->level == setup)
     {
          wrap_exact("Setup Menu:", 1, 1);
          MainSetupPanel(sub);
     }
     else if (sub->level == exec)
     {
          wrap_exact("Run Menu:", 1, 1);
          MainExecPanel(sub);
     }
     else
     {
          ErrorQuit(sub);
          
     }
}
void Menu::MainMenuPanel(Menu *sub)
{
     //Prompt possible entries:
     if (sub->SetupCompleted)
     {
         wrap_exact("Run", 2, 1);
     }
     wrap_exact("Setup", 2, 1);
     wrap_exact("Quit", 2, 1);
     while(true) {
         InputLine(sub);   //Grab input:
         if (stricmp(sub->LastCommand.c_str(), "Quit") == 0)
         {
              break;
         }
         else if (stricmp(sub->LastCommand.c_str(), "Setup") == 0)
         {
              sub->level = setup;
              MainSwitchPanel(sub);
              break;
         }
         else if (stricmp(sub->LastCommand.c_str(), "Run") == 0 && sub->SetupCompleted)
         {
              sub->level = exec;
              MainSwitchPanel(sub);
              break;
         }
         else
         {
               wrap_exact("Retry input please: ", 1, 0); 
         }
     }
}
void Menu::MainSetupPanel(Menu *sub)
{
     sub->SetupCompleted = true;
     sub->level = home;
     MainSwitchPanel(sub);
}
void Menu::MainExecPanel(Menu *sub)
{
     
}
void Menu::ErrorQuit(Menu *sub)
{
     wrap_exact(INVALID_MENU, 0, 1);
     wrap_exact("Abort Beacon? ", 1, 0);
     while(true) {
         InputLine(sub);       //Grab input:
         if (stricmp(sub->LastCommand.c_str(), "yes") == 0)
         {
              abort();
              break;
         }
         else if (stricmp(sub->LastCommand.c_str(), "no") == 0)
         {
              sub->level = home;
              wrap_exact("...Reverting to main menu", 0, 2); 
              MainSwitchPanel(sub);
              break;
         }
         else
         {
               wrap_exact("Retry input please: ", 1, 0); 
         }
     }
}
void Menu::InputLine(Menu *sub)
{
     cin >> sub->LastCommand;
}
