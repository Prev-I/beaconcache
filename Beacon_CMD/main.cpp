#include "main.h"
#include "menu.h"
#include "file_system.h"

int main(int argc, char *argv[])
{
	//Obtain saved data:
	/*Reminder: Please create a settings file handling class. :P
    ReadFile *file = new ReadFile(std::string("config.txt"));
	if (file->GetData())
	{
      //....
    }
    delete file;
    */
	//Create Menu instance:
    Menu *box = new Menu(home);
    //Ending Beacon Cache:
    delete box;
    //system("PAUSE");
    return EXIT_SUCCESS;
}
std::string trim(std::string unfiltered)
{
	if (unfiltered.length() != 0)
	{
		for (unsigned long int index = 0; index < unfiltered.length(); index++)
		{
			if (unfiltered.at(index) == '\r')
			{
				unfiltered.erase(index, 1);
			}
		}
	}
	return unfiltered;
}
